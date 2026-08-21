<table cellpadding="0" cellspacing="0" style="width: 100%; text-align: center; font-family: helvetica;">
    <tr>
        <td align="center" style="vertical-align: middle;">
            <table cellpadding="10" cellspacing="0" style="background-color: {{ $hexColor }}; width: 85%; margin: 0 auto; text-align: center; border-radius: 6px;">
                <tr>
                    <td style="font-size: 12pt; font-weight: bold; color: #ffffff; font-family: courier; line-height: 1.4;">
                        @php
                            $parts = explode('/', $ordner->code);
                            $line1 = isset($parts[0]) && isset($parts[1]) ? $parts[0] . ' - ' . $parts[1] : $ordner->code;
                            $line2 = isset($parts[2]) ? $parts[2] : '';
                        @endphp
                        {{ $line1 }}
                        @if($line2)
                            <br />{{ $line2 }}
                        @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
