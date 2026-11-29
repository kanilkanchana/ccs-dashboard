<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;background:#eef2f4;color:#142630;font-family:Arial,sans-serif">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eef2f4">
        <tr><td align="center" style="padding:24px 12px">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="width:100%;max-width:600px;background:#ffffff;border:1px solid #dce4e8;border-radius:14px;overflow:hidden">
                <tr><td style="background:#10232e;border-top:6px solid #efbf35;padding:24px;color:#ffffff">
                    <p style="margin:0;font-weight:bold;font-size:16px;color:#f7cd58">C.C.S. Solutions</p>
                    <h1 style="margin:12px 0 0;font-size:26px;line-height:1.25">{{ $title }}</h1>
                </td></tr>
                <tr><td style="padding:24px;font-size:15px;line-height:1.6">
                    <p style="margin:0 0 8px">Hi {{ $name }},</p>
                    <p style="margin:0 0 20px">{{ $description }}</p>
                    <table width="100%" cellspacing="0" cellpadding="0" style="background:#f4f7f8;border:1px solid #e0e7eb;border-radius:8px">
                        @foreach($details as $label => $value)
                            <tr>
                                <th scope="row" align="left" width="42%" style="padding:8px 12px;color:#425965;font-size:14px">{{ $label }}</th>
                                <td style="padding:8px 12px;font-weight:bold;font-size:14px;overflow-wrap:anywhere">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </table>
                    <p style="margin:20px 0 0">Need to get in touch? <a href="https://ccssolutions.lk/" style="color:#1d526c">Visit C.C.S. Solutions</a>.</p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
