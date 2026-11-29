<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }} | CCS Solutions</title>
</head>
<body bgcolor="#f0f4f7" style="margin:0;padding:0;background-color:#f0f4f7;color:#102b3b;font-family:Arial,'Noto Sans Sinhala',sans-serif;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#f0f4f7">
<tr><td align="center" style="padding:24px 12px;">
<!--[if mso]><table role="presentation" width="600" align="center"><tr><td><![endif]-->
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="max-width:600px;border:1px solid #d8e3eb;border-radius:14px;overflow:hidden;">
<tr><td bgcolor="#123448" style="padding:24px;color:#ffffff;border-top:5px solid #efb34a;">
<p style="margin:0 0 12px;color:#ffdb92;font-size:13px;font-weight:bold;letter-spacing:1px;">CCS SOLUTIONS</p>
<h1 style="margin:0;font-size:25px;line-height:1.3;color:#ffffff;">{{ $title }}</h1>
<p lang="si" style="margin:6px 0 0;color:#d8e7ef;font-size:16px;line-height:1.5;">{{ $titleSi }}</p>
</td></tr>
<tr><td style="padding:22px 20px;">
<p style="margin:0 0 5px;font-size:15px;line-height:1.6;">{{ $description }}</p>
<p lang="si" style="margin:0 0 18px;color:#405565;font-size:14px;line-height:1.7;">{{ $descriptionSi }}</p>
<table width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;border:1px solid #dbe5ec;table-layout:fixed;">
@foreach($rows as [$label, $labelSi, $value, $valueSi])
<tr>
<th scope="row" width="44%" align="left" bgcolor="#edf4f8" style="padding:12px 10px;border-bottom:1px solid #dbe5ec;font-size:13px;line-height:1.5;vertical-align:middle;overflow-wrap:anywhere;">
{{ $label }}<br><span lang="si" style="font-weight:normal;color:#405565;">{{ $labelSi }}</span>
</th>
<td style="padding:12px 10px;border-bottom:1px solid #dbe5ec;font-size:15px;font-weight:bold;line-height:1.5;vertical-align:middle;overflow-wrap:anywhere;">
{{ $value }}@if($valueSi !== null)<br><span lang="si" style="font-size:13px;font-weight:normal;color:#405565;">{{ $valueSi }}</span>@endif
</td>
</tr>
@endforeach
</table>
<p style="margin:20px 0 5px;font-size:14px;line-height:1.5;">{{ $support }}</p>
<p lang="si" style="margin:0 0 12px;color:#405565;font-size:14px;line-height:1.7;">{{ $supportSi }}</p>
<table role="presentation" cellspacing="0" cellpadding="0"><tr><td bgcolor="#efb34a" style="border-radius:6px;">
<a href="{{ $contact }}" style="display:inline-block;padding:11px 14px;color:#102b3b;font-size:14px;font-weight:bold;text-decoration:none;">Contact us <span lang="si">· අප අමතන්න</span></a>
</td></tr></table>
</td></tr>
<tr><td bgcolor="#edf4f8" style="padding:15px 20px;border-top:1px solid #dbe5ec;color:#405565;font-size:12px;line-height:1.65;">
<strong>{{ $notice }}</strong><br><span lang="si">{{ $noticeSi }}</span>
</td></tr>
</table>
<!--[if mso]></td></tr></table><![endif]-->
</td></tr>
</table>
</body>
</html>
