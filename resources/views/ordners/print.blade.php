<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Label Ordner - {{ $ordner->code }}</title>
    <style>
        @page {
            size: auto;
            margin: 0;
        }
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        /* Container for print label matching the layout proportions */
        .label-container {
            width: 80mm;
            height: 260mm;
            background-color: white;
            border: 1px solid #d1d5db;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: row;
            overflow: hidden;
            box-sizing: border-box;
        }

        /* Sidebar Kiri - Hijau */
        .sidebar {
            width: 16mm;
            background-color: #10b981; /* emerald-500 matching the premium green */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .sidebar-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 15pt;
            font-weight: bold;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            white-space: nowrap;
        }

        /* Area Utama Kanan */
        .main-content {
            flex: 1;
            padding: 8mm 5mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            height: 100%;
            box-sizing: border-box;
        }

        /* Logo */
        .logo-img {
            width: 32mm;
            height: 32mm;
            object-fit: contain;
            margin-top: 2mm;
        }

        /* Kotak Tahun */
        .year-box {
            width: 80%;
            border: 2px solid #10b981;
            background-color: #f9fafb;
            border-radius: 8px;
            padding: 3mm 0;
            font-size: 26pt;
            font-weight: bold;
            color: #10b981;
            margin-top: 4mm;
        }

        /* Kategori & Periode */
        .section-label {
            font-size: 9pt;
            color: #9ca3af;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 2mm;
        }

        .category-title {
            font-size: 14pt;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            line-height: 1.4;
            padding: 0 1mm;
        }

        .divider {
            width: 80%;
            border-top: 2px dotted #cbd5e1;
            margin: 5mm 0;
        }

        .period-value {
            font-size: 14pt;
            font-weight: bold;
            color: #10b981;
            text-transform: uppercase;
        }

        /* Kotak Kode di Bagian Bawah */
        .code-box {
            width: 88%;
            background-color: #10b981;
            color: white;
            border-radius: 8px;
            padding: 4mm 2mm;
            font-size: 16pt;
            font-weight: bold;
            line-height: 1.5;
            margin-bottom: 2mm;
        }

        .code-line {
            display: block;
            letter-spacing: 0.05em;
        }

        /* Print Settings */
        @media print {
            body {
                background-color: white;
                padding: 0;
                display: block;
            }
            .label-container {
                border: none;
                box-shadow: none;
                margin: 0;
                page-break-inside: avoid;
            }
            .no-print {
                display: none;
            }
        }

        /* Float Print Button (for screen view) */
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #10b981;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            cursor: pointer;
            border: none;
            z-index: 9999;
        }
        .print-btn:hover {
            background-color: #059669;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">Cetak Sekarang</button>

    <div class="label-container">
        <!-- Sidebar Hijau dengan teks Vertikal -->
        <div class="sidebar">
            <div class="sidebar-text">
                {{ $ordner->unit?->name }}
            </div>
        </div>

        <!-- Main Content Punggung Ordner -->
        <div class="main-content">
            <!-- Logo KKUSB -->
            <img src="{{ asset('images/kkusb/logo.png') }}" class="logo-img" alt="Logo KKUSB" />

            <!-- Kotak Tahun -->
            <div class="year-box">
                {{ preg_match('/^\d{4}$/', $ordner->period) ? $ordner->period : date('Y') }}
            </div>

            <!-- Kategori Area -->
            <div style="margin-top: 8mm; margin-bottom: 2mm; width: 100%;">
                <div class="section-label">KATEGORI</div>
                <div class="category-title">
                    {{ $ordner->category?->name }}
                </div>
            </div>

            <!-- Garis Batas Dotted -->
            <div class="divider"></div>

            <!-- Periode Area -->
            <div style="margin-bottom: 8mm; width: 100%;">
                <div class="section-label">PERIODE</div>
                <div class="period-value">
                    {{ $ordner->period }}
                </div>
            </div>

            <!-- Kotak Kode Unik Ordner -->
            <div class="code-box">
                @php
                    $parts = explode('/', $ordner->code);
                    $line1 = isset($parts[0]) && isset($parts[1]) ? $parts[0] . ' - ' . $parts[1] : $ordner->code;
                    $line2 = isset($parts[2]) ? $parts[2] : '';
                @endphp
                <span class="code-line">{{ $line1 }}</span>
                @if($line2)
                    <span class="code-line" style="margin-top: 1px;">{{ $line2 }}</span>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Trigger print after loading
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 600);
        };
    </script>
</body>
</html>
