<table cellpadding="0" cellspacing="0" style="width: 100%; text-align: center; font-family: helvetica;">
    <!-- Top Padding -->
    <tr>
        <td style="height: 15px;"></td>
    </tr>

    <!-- Logo Section -->
    <tr>
        <td align="center" style="height: 80px; vertical-align: middle;">
            <img src="{{ public_path('images/kkusb/logo.png') }}" style="width: 110px; height: 110px;" />
        </td>
    </tr>

    <!-- Spacer -->
    <tr>
        <td style="height: 15px;"></td>
    </tr>

    <!-- ORDNER Text Section -->
    <tr>
        <td align="center" style="height: 40px; vertical-align: middle;">
            <div style="font-size: 24pt; font-weight: bold; color: {{ $hexColor }}; font-family: courier; text-align: center; letter-spacing: 0.15em;">
                ORDNER
            </div>
        </td>
    </tr>

    <!-- Spacer -->
    <tr>
        <td style="height: 25px;"></td>
    </tr>

    <!-- Category Section -->
    <tr>
        <td align="center" style="padding-left: 12px; padding-right: 12px; vertical-align: middle;">
            <div style="font-size: 9pt; color: #9ca3af; font-weight: bold; letter-spacing: 0.1em; text-transform: uppercase;">KATEGORI</div>
            <div style="font-size: 14pt; font-weight: bold; color: #1e293b; text-transform: uppercase; margin-top: 5px; font-family: helvetica;">
                {{ $ordner->category?->code }}
            </div>
        </td>
    </tr>

    <!-- Spacer -->
    <tr>
        <td style="height: 15px;"></td>
    </tr>

    <!-- Dotted Divider -->
    <tr>
        <td align="center" style="vertical-align: middle; color: #cbd5e1; font-size: 16pt; letter-spacing: 1.5px;">
            .......................
        </td>
    </tr>

    <!-- Spacer -->
    <tr>
        <td style="height: 15px;"></td>
    </tr>

    <!-- Period Section -->
    <tr>
        <td align="center" style="vertical-align: middle;">
            <div style="font-size: 9pt; color: #64748b; font-weight: bold; letter-spacing: 0.1em; text-transform: uppercase;">PERIODE</div>
            <div style="font-size: 14pt; font-weight: bold; color: {{ $hexColor }}; text-transform: uppercase; margin-top: 5px; font-family: helvetica;">
                {{ $ordner->period }}
            </div>
        </td>
    </tr>
</table>
