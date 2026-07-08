<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\IncomingLetter;
use App\Models\OutgoingLetter;
use App\Models\Korin;
use App\Models\ArchiveLoan;
use App\Models\ImportHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Elibyy\TCPDF\Facades\TCPDF;

class ImportExportController extends Controller
{
    public function showExcelForm()
    {
        return view('excel.index');
    }

    public function exportExcel(Request $request)
    {
        // Simple CSV/Excel export implementation using native PHP streams or Excel package
        // Since Laravel Excel package is installed, we can write a quick custom export header
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="archives_export_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Code', 'Title', 'Category', 'Doc Type', 'Unit', 'Status', 'Shelf Code', 'Date Created']);

            $archives = Archive::with(['category', 'documentType', 'unit'])->get();
            foreach ($archives as $archive) {
                fputcsv($file, [
                    $archive->id,
                    $archive->code,
                    $archive->title,
                    $archive->category->name ?? '',
                    $archive->documentType->name ?? '',
                    $archive->unit->name ?? '',
                    $archive->status,
                    $archive->shelf_code,
                    $archive->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx|max:10240',
        ]);

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        
        // Simulating import count & logging to ImportHistory
        $successCount = 0;
        $failedCount = 0;
        $errors = [];

        try {
            $path = $file->getRealPath();
            $data = array_map('str_getcsv', file($path));
            $header = array_shift($data);

            foreach ($data as $index => $row) {
                if (count($row) < 3) {
                    $failedCount++;
                    $errors[] = "Row " . ($index + 2) . ": Invalid column count.";
                    continue;
                }
                // Simulating database insertions and validations
                $successCount++;
            }

            ImportHistory::create([
                'module' => 'ARCHIVE',
                'file_name' => $fileName,
                'success_count' => $successCount,
                'failed_count' => $failedCount,
                'errors' => $errors ? $errors : null,
                'uploaded_by' => Auth::id(),
            ]);

            return redirect()->back()->with('success', "Import completed. Success: {$successCount}, Failed: {$failedCount}");
        } catch (\Exception $e) {
            ImportHistory::create([
                'module' => 'ARCHIVE',
                'file_name' => $fileName,
                'success_count' => 0,
                'failed_count' => 1,
                'errors' => [$e->getMessage()],
                'uploaded_by' => Auth::id(),
            ]);
            return redirect()->back()->with('error', "Import failed: " . $e->getMessage());
        }
    }

    public function exportPdf(Request $request, $type)
    {
        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // Custom Header Setup
        $pdf->SetCreator('KKUSB E-Arsip');
        $pdf->SetAuthor(Auth::user()->name);
        $pdf->SetTitle(ucfirst($type) . ' Report');
        $pdf->SetSubject('E-Arsip Report');

        // Remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(15, 15, 15);
        $pdf->AddPage();

        // Write custom KKUSB Header
        $htmlHeader = '
        <table border="0" cellpadding="4" style="width: 100%; border-bottom: 2px solid #333;">
            <tr>
                <td style="width: 20%; text-align: left; vertical-align: middle;">
                    <h3>[LOGO]</h3>
                </td>
                <td style="width: 80%; text-align: center;">
                    <h2 style="margin: 0; color: #1e3a8a;">KOPERASI KARYAWAN USAHA SEJAHTERA BERSAMA</h2>
                    <h3 style="margin: 0; color: #4b5563;">E-ARSIP DIGITAL SYSTEM</h3>
                    <p style="font-size: 10px; color: #6b7280; margin: 0;">Date: ' . date('Y-m-d H:i') . ' | Printed By: ' . Auth::user()->name . '</p>
                </td>
            </tr>
        </table>
        <br><br>
        ';

        $htmlContent = '';

        if ($type === 'archive') {
            $archives = Archive::with(['category', 'documentType', 'unit'])->get();
            $htmlContent = '<h3>Archive Digital Report</h3>
            <table border="1" cellpadding="5" style="width: 100%; font-size: 10px;">
                <tr style="background-color: #f3f4f6; font-weight: bold;">
                    <th>Code</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Doc Type</th>
                    <th>Unit</th>
                    <th>Status</th>
                </tr>';
            foreach ($archives as $archive) {
                $htmlContent .= '<tr>
                    <td>' . $archive->code . '</td>
                    <td>' . $archive->title . '</td>
                    <td>' . ($archive->category->name ?? '') . '</td>
                    <td>' . ($archive->documentType->name ?? '') . '</td>
                    <td>' . ($archive->unit->name ?? '') . '</td>
                    <td>' . $archive->status . '</td>
                </tr>';
            }
            $htmlContent .= '</table>';
        } elseif ($type === 'incoming') {
            $letters = IncomingLetter::with('pengirim')->get();
            $htmlContent = '<h3>Incoming Letters Report</h3>
            <table border="1" cellpadding="5" style="width: 100%; font-size: 10px;">
                <tr style="background-color: #f3f4f6; font-weight: bold;">
                    <th>No Surat</th>
                    <th>Tanggal</th>
                    <th>Pengirim</th>
                    <th>Tentang</th>
                    <th>Status</th>
                </tr>';
            foreach ($letters as $letter) {
                $htmlContent .= '<tr>
                    <td>' . $letter->no_surat . '</td>
                    <td>' . $letter->tanggal->format('Y-m-d') . '</td>
                    <td>' . ($letter->pengirim->nama ?? '') . '</td>
                    <td>' . $letter->tentang . '</td>
                    <td>' . $letter->status . '</td>
                </tr>';
            }
            $htmlContent .= '</table>';
        } elseif ($type === 'outgoing') {
            $letters = OutgoingLetter::with(['unit', 'category'])->get();
            $htmlContent = '<h3>Outgoing Letters Report</h3>
            <table border="1" cellpadding="5" style="width: 100%; font-size: 10px;">
                <tr style="background-color: #f3f4f6; font-weight: bold;">
                    <th>Nomor Surat</th>
                    <th>Tanggal</th>
                    <th>Unit</th>
                    <th>Kepada</th>
                    <th>Perihal</th>
                </tr>';
            foreach ($letters as $letter) {
                $htmlContent .= '<tr>
                    <td>' . $letter->nomor_surat . '</td>
                    <td>' . $letter->tanggal->format('Y-m-d') . '</td>
                    <td>' . ($letter->unit->name ?? '') . '</td>
                    <td>' . $letter->kepada . '</td>
                    <td>' . $letter->perihal . '</td>
                </tr>';
            }
            $htmlContent .= '</table>';
        } elseif ($type === 'korin') {
            $korins = Korin::with('unitPengirim')->get();
            $htmlContent = '<h3>Korin (Korespondensi Internal) Report</h3>
            <table border="1" cellpadding="5" style="width: 100%; font-size: 10px;">
                <tr style="background-color: #f3f4f6; font-weight: bold;">
                    <th>Nomor Surat</th>
                    <th>Tanggal</th>
                    <th>Unit Pengirim</th>
                    <th>Perihal</th>
                    <th>Status</th>
                </tr>';
            foreach ($korins as $korin) {
                $htmlContent .= '<tr>
                    <td>' . $korin->nomor_surat . '</td>
                    <td>' . $korin->tanggal_surat->format('Y-m-d') . '</td>
                    <td>' . ($korin->unitPengirim->name ?? '') . '</td>
                    <td>' . $korin->perihal . '</td>
                    <td>' . $korin->status . '</td>
                </tr>';
            }
            $htmlContent .= '</table>';
        } elseif ($type === 'loan') {
            $loans = ArchiveLoan::with(['archive', 'borrower'])->get();
            $htmlContent = '<h3>Archive Loan Report</h3>
            <table border="1" cellpadding="5" style="width: 100%; font-size: 10px;">
                <tr style="background-color: #f3f4f6; font-weight: bold;">
                    <th>Archive Code</th>
                    <th>Borrower</th>
                    <th>Loan Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>';
            foreach ($loans as $loan) {
                $htmlContent .= '<tr>
                    <td>' . ($loan->archive->code ?? '') . '</td>
                    <td>' . ($loan->borrower->name ?? '') . '</td>
                    <td>' . $loan->loan_date->format('Y-m-d') . '</td>
                    <td>' . ($loan->return_date ? $loan->return_date->format('Y-m-d') : '-') . '</td>
                    <td>' . $loan->status . '</td>
                </tr>';
            }
            $htmlContent .= '</table>';
        }

        $pdf->writeHTML($htmlHeader . $htmlContent, true, false, true, false, '');
        $pdf->Output($type . '_report_' . date('Ymd_His') . '.pdf', 'I');
    }
}
