<!DOCTYPE html>
<html>

<head>
    <title>Print Korin</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #111111;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header-title {
            font-size: 16pt;
            font-weight: bold;
            text-decoration: underline;
            letter-spacing: 1px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }

        .info-table td {
            vertical-align: top;
            padding: 4px 0;
            font-size: 11pt;
        }

        .info-table td.label-col {
            width: 80px;
            font-weight: bold;
        }

        .info-table td.colon-col {
            width: 20px;
            text-align: center;
        }

        .content-body {
            text-align: justify;
            margin-bottom: 40px;
            font-size: 12pt;
        }

        .esign-box {
            width: 230px;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .esign-logo {
            width: 45px;
            height: auto;
            vertical-align: middle;
        }

        .esign-text-title {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            color: #0e72b4;
            font-weight: bold;
            line-height: 1.2;
        }

        .esign-text-date {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7pt;
            color: #555555;
            margin-top: 3px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <span class="header-title">KORESPONDENSI INTERN</span><br>
        <span style="font-size: 11pt; font-weight: bold;">No. {{ $korin->nomor_surat }}</span>
    </div>

    <!-- Metadata / Info Table -->
    <table class="info-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 70px; font-weight: bold; padding: 4px 0;">Kepada</td>
            <td style="width: 20px; text-align: center; padding: 4px 0;">:</td>
            <td style="width: 450px; padding: 4px 0;"><strong>{{ $korin->korinTujuans->isNotEmpty() ? $korin->korinTujuans->map(fn($t) => $t->unitTujuan->name ?? '-')->implode(', ') : '-' }}</strong></td>
        </tr>
        <tr>
            <td style="width: 70px; font-weight: bold; padding: 4px 0;">Dari</td>
            <td style="width: 20px; text-align: center; padding: 4px 0;">:</td>
            <td style="width: 450px; padding: 4px 0;">{{ $korin->unitPengirim->name ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 70px; font-weight: bold; padding: 4px 0;">Perihal</td>
            <td style="width: 20px; text-align: center; padding: 4px 0;">:</td>
            <td style="width: 450px; padding: 4px 0;"><u>{{ $korin->perihal }}</u></td>
        </tr>
    </table>

    <hr style="border: 0.5px solid #444444; margin-bottom: 25px;">

    <!-- Content -->
    <div class="content-body">
        <p>Dengan hormat,</p>
        <div style="min-height: 150px;">
            {!! $korin->isi !!}
        </div>
        <p style="margin-top: 30px;">Demikian atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>
    </div>

    <!-- Signature (Using Table Layout for stable side-by-side alignment) -->
    <table style="width: 100%; margin-top: 40px;" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 45%; font-size: 11pt; line-height: 1.4;">
                Gresik, {{ \Carbon\Carbon::parse($korin->tanggal_surat)->translatedFormat('d F Y') }}<br>
                <strong>KopKar Usaha Sejahtera Bersama</strong><br>
                
                @if($korin->is_esign)
                    <div class="esign-box">
                        <table style="width: 100%;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="width: 55px; text-align: center; vertical-align: middle;">
                                    <img src="{{ public_path('images/kkusb/esign-logo.png') }}" class="esign-logo" />
                                </td>
                                <td style="vertical-align: middle; padding-left: 5px;">
                                    <div class="esign-text-title">Ditandatangani</div>
                                    <div class="esign-text-title">secara elektronik</div>
                                    <div class="esign-text-date">
                                        {{ $korin->created_at ? $korin->created_at->format('d/m/Y H:i:s') : date('d/m/Y H:i:s') }}
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                @else
                    <br><br><br><br>
                @endif
                
                <span style="text-decoration: underline; font-weight: bold;">{{ $korin->pembuat->name ?? '-' }}</span><br>
                <span>Unit {{ $korin->unitPengirim->name ?? '-' }}</span>
            </td>
        </tr>
    </table>

    <!-- Disposisi (Box Container) -->
    @if($hasTujuanPengurus)
    <table style="width: 100%; margin-top: 50px;" cellpadding="0" cellspacing="0">
        <tr>
            <td colspan="3" style="font-size: 12pt; font-weight: bold; text-decoration: underline; padding-bottom: 8px;">
                Disposisi Pengurus :
            </td>
        </tr>
        <tr>
            <td style="width: 100px; font-weight: bold; padding: 4px 0;">1. Ketua</td>
            <td style="width: 20px; text-align: center; padding: 4px 0;">:</td>
            <td style="width: 480px; padding: 4px 0; color: #333333;">{{ $disposisiKetua }}</td>
        </tr>
        <tr>
            <td style="width: 100px; font-weight: bold; padding: 4px 0;">2. Bendahara</td>
            <td style="width: 20px; text-align: center; padding: 4px 0;">:</td>
            <td style="width: 480px; padding: 4px 0; color: #333333;">{{ $disposisiBendahara }}</td>
        </tr>
        <tr>
            <td style="width: 100px; font-weight: bold; padding: 4px 0;">3. Sekretaris</td>
            <td style="width: 20px; text-align: center; padding: 4px 0;">:</td>
            <td style="width: 480px; padding: 4px 0; color: #333333;">{{ $disposisiSekretaris }}</td>
        </tr>
    </table>
    @endif
</body>

</html>
