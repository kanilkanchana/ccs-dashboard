<?php
namespace App\Services;

/** Shared, escaped A4 layout for staff and signed-in customers. No external assets. */
final class CcsJobCardPaper
{
    private static function e($value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

    public static function html(array $data, bool $screen=false, ?string $download=null): string
    {
        $e=fn($v)=>self::e($v);
        $readings=$data['readings']??[];
        $count=max(34, (int)($data['module_count']??0), ...array_map('intval',array_keys($readings)));
        $count=min(100,$count);
        $pages=(int)ceil($count/34);
        $html='<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CCS Solutions Job Card</title><style>
        @page{size:A4;margin:12mm}body{font-family:dejavusans,Arial,sans-serif;color:#151515;font-size:10pt;line-height:1.35;margin:0;background:#fff}
        h1{text-align:center;font-size:28pt;margin:0 0 3mm;font-weight:700;letter-spacing:.4pt}h2{text-align:center;font-size:17pt;margin:0 0 6mm}table{border-collapse:collapse;width:100%}td,th{vertical-align:middle}.info td{padding:1.6mm 1mm;border-bottom:.2mm dotted #999;vertical-align:top;overflow-wrap:anywhere}.info .key{width:19%;font-weight:bold;color:#444}.info .val{width:31%;font-size:10pt}.columns{margin-top:6mm;table-layout:fixed}.columns>tbody>tr>td{vertical-align:top}.modules{table-layout:fixed}.modules th,.modules td{border:.22mm solid #555;padding:.7mm .8mm;font-size:9pt;height:6.8mm;overflow-wrap:anywhere}.modules th{height:6mm;background:#f1f1f1;font-size:8.8pt;text-align:left}.number{width:11%;text-align:center}.voltage{width:23%}.serial{width:66%}.services{margin-top:3mm;table-layout:fixed}.services td{border-bottom:.2mm dotted #999;padding:1.3mm .5mm;font-size:9pt;height:6.8mm}.services .label{font-weight:bold;width:31%}.muted{color:#555;font-size:8pt}.page-label{text-align:right;font-size:8pt;color:#555;margin-top:3mm}.page-break{page-break-before:always}.toolbar{display:none}
        '.($screen?'@media screen{body{background:#e7e7e9;padding:14px}.sheet{max-width:186mm;padding:12mm;margin:0 auto 16px;background:white;box-shadow:0 2px 14px #0002;box-sizing:content-box}.toolbar{max-width:186mm;display:flex;flex-wrap:wrap;gap:10px;margin:0 auto 12px}.toolbar a,.toolbar button{background:#18181b;color:white;border:0;border-radius:7px;padding:10px 15px;text-decoration:none;font:inherit;cursor:pointer}.toolbar .primary{background:#ea580c}@media(max-width:750px){body{padding:6px}.sheet{padding:12px;overflow-x:auto}.sheet .columns{min-width:560px}h1{font-size:23pt}}}@media print{.sheet{margin:0;padding:0;box-shadow:none}.toolbar{display:none!important}}':'').'</style></head><body>';
        if($screen){$html.='<div class="toolbar">'.($download?'<a class="primary" href="'.$e($download).'">Download PDF</a>':'').'<button type="button" onclick="window.print()">Print / Save as PDF</button></div>';}
        $moduleTable=function(int $start,int $end)use($readings,$e):string{
            $out='<table class="modules"><thead><tr><th class="number">No.</th><th class="voltage">Voltage</th><th class="serial">Serial Number</th></tr></thead><tbody>';
            for($p=$start;$p<=$end;$p++){$r=$readings[$p]??[];$out.='<tr><td class="number">'.$p.'</td><td class="voltage">'.$e($r['voltage']??'').'</td><td class="serial">'.$e($r['serial']??'').'</td></tr>';}
            return $out.'</tbody></table>';
        };
        $pairs=[['Job No:',$data['job_number']??'','Date:',$data['date']??''],['Vehicle:',$data['vehicle']??'','Time:',$data['time']??''],['Vehicle No:',$data['plate']??'','Nature of Job:',$data['nature']??''],['Mileage:',$data['mileage']??'','Phone No:',$data['phone']??''],['Customer Name:',$data['customer']??'','','']];
        for($page=0;$page<$pages;$page++){
            $offset=$page*34;
            $html.='<div class="sheet'.($page?' page-break':'').'"><h1>C.C.S. Solutions</h1><h2>Job Card'.($page?' - continuation':'').'</h2><table class="info"><tbody>';
            foreach($pairs as [$l,$v,$r,$w]){$html.='<tr><td class="key">'.$e($l).'</td><td class="val">'.$e($v).'</td>'.($r===''?'<td colspan="2" style="border:0"></td>':'<td class="key">'.$e($r).'</td><td class="val">'.$e($w).'</td>').'</tr>';}
            $html.='</tbody></table><table class="columns"><tbody><tr><td style="width:49%">'.$moduleTable($offset+1,min(100,$offset+20)).'</td><td style="width:2%"></td><td style="width:49%">';
            if($offset+21<=100)$html.=$moduleTable($offset+21,min(100,$offset+34));
            if($page===0){$html.='<table class="services"><tbody>';$services=$data['services']??[];for($i=0;$i<6;$i++){$html.='<tr><td class="label">Service '.($i+1).':</td><td>'.$e($services[$i]??'').'</td></tr>';}$html.='</tbody></table>';}
            $html.='</td></tr></tbody></table><p class="page-label">'.$e($data['job_number']??'').(!empty($data['service_date'])&&$data['service_date']!==($data['date']??'')?' &middot; Service date: '.$e($data['service_date']):'').' &middot; Page '.($page+1).' of '.$pages.'</p></div>';
        }
        return $html.'</body></html>';
    }

    public function pdf(array $data): string
    {
        $autoload=base_path('ccs-care-pdf/vendor/autoload.php');
        if(!is_file($autoload))throw new \RuntimeException('CCS PDF component is not installed.');
        require_once $autoload;
        $dir=storage_path('app/private/ccs-care-pdf');
        if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir))throw new \RuntimeException('Cannot create private PDF cache.');
        $pdf=new \Mpdf\Mpdf(['tempDir'=>$dir,'format'=>'A4','margin_left'=>12,'margin_right'=>12,'margin_top'=>12,'margin_bottom'=>12,'default_font'=>'freeserif','autoScriptToLang'=>true,'autoLangToFont'=>true]);
        $pdf->SetTitle('CCS Solutions Job Card');$pdf->SetAuthor('CCS Solutions');
        $pdf->WriteHTML(self::html($data));
        return $pdf->Output('','S');
    }
}
