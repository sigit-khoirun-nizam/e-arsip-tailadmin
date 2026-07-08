<table cellpadding="0" cellspacing="0" style="width: 100%; text-align: center; font-family: helvetica;">
    <!-- Top Padding -->
    <tr>
        <td style="height: 10px;"></td>
    </tr>

    <!-- Logo Section -->
    <tr>
        <td align="center" style="height: 70px; vertical-align: middle;">
            <img src="{{ public_path('images/kkusb/logo.png') }}" style="width: 90px; height: 90px;" />
        </td>
    </tr>

    <!-- Spacer -->
    <tr>
        <td style="height: {{ $withArchives ? '12px' : '25px' }};"></td>
    </tr>

    <!-- BOX Text Section -->
    <tr>
        <td align="center" style="height: 40px; vertical-align: middle;">
            <div style="font-size: 24pt; font-weight: bold; color: {{ $hexColor }}; font-family: courier; text-align: center; letter-spacing: 0.15em;">
                BOX
            </div>
        </td>
    </tr>

    <!-- Spacer -->
    <tr>
        <td style="height: {{ $withArchives ? '12px' : '25px' }};"></td>
    </tr>

    <!-- Name / Title Section -->
    <tr>
        <td align="center" style="padding-left: 12px; padding-right: 12px; vertical-align: middle;">
            <div style="font-size: 8.5pt; color: #9ca3af; font-weight: bold; letter-spacing: 0.1em; text-transform: uppercase;">NAMA BOX</div>
            <div style="font-size: 13pt; font-weight: bold; color: #1e293b; text-transform: uppercase; margin-top: 4px; font-family: helvetica;">
                {{ $box->name }}
            </div>
        </td>
    </tr>

    <!-- Spacer -->
    <tr>
        <td style="height: {{ $withArchives ? '10px' : '15px' }};"></td>
    </tr>

    <!-- Dotted Divider -->
    <tr>
        <td align="center" style="vertical-align: middle; color: #cbd5e1; font-size: 14pt; letter-spacing: 1.5px;">
            .......................
        </td>
    </tr>

    <!-- Spacer -->
    <tr>
        <td style="height: {{ $withArchives ? '10px' : '15px' }};"></td>
    </tr>

    <!-- Unit Section -->
    <tr>
        <td align="center" style="vertical-align: middle;">
            <div style="font-size: 8.5pt; color: #64748b; font-weight: bold; letter-spacing: 0.1em; text-transform: uppercase;">UNIT KERJA</div>
            <div style="font-size: 13pt; font-weight: bold; color: {{ $hexColor }}; text-transform: uppercase; margin-top: 4px; font-family: helvetica;">
                {{ $box->unit?->name }}
            </div>
        </td>
    </tr>

    @if($withArchives && !empty($archives) && count($archives) > 0)
        <!-- Spacer -->
        <tr>
            <td style="height: 10px;"></td>
        </tr>
        <!-- Dotted Divider -->
        <tr>
            <td align="center" style="vertical-align: middle; color: #cbd5e1; font-size: 14pt; letter-spacing: 1.5px;">
                .......................
            </td>
        </tr>
        <!-- Spacer -->
        <tr>
            <td style="height: 10px;"></td>
        </tr>
        <!-- Archives List -->
        <tr>
            <td align="center" style="padding-left: 8px; padding-right: 8px; vertical-align: middle;">
                <div style="font-size: 8pt; color: #9ca3af; font-weight: bold; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 6px;">DAFTAR ARSIP DOKUMEN</div>
                <table cellpadding="3" cellspacing="0" style="width: 100%; border: 1px solid #e2e8f0; background-color: #f8fafc; font-family: courier; font-size: 7.5pt; text-align: center; border-radius: 4px; margin: 0 auto;">
                    @php
                        $chunks = array_chunk($archives->toArray(), 2);
                    @endphp
                    @foreach($chunks as $row)
                        <tr>
                            <td style="border-bottom: 1px solid #f1f5f9; color: #334155; font-weight: bold; padding: 3px 6px; width: 50%; text-align: center;">
                                {{ $row[0]['code'] }}
                            </td>
                            <td style="border-bottom: 1px solid #f1f5f9; color: #334155; font-weight: bold; padding: 3px 6px; width: 50%; text-align: center;">
                                @if(isset($row[1]))
                                    {{ $row[1]['code'] }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
    @endif
</table>
