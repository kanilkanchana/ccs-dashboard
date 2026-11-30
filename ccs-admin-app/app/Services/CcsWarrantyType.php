<?php
namespace App\Services;
final class CcsWarrantyType
{
    public const LABELS=['service'=>'Service Warranty','item'=>'Item Warranty','serial'=>'Serial Number Warranty'];
    public static function of(array $snapshot,$itemId=null): string
    {
        $type=$snapshot['warranty_type']??null;
        if(isset(self::LABELS[$type??'']))return $type;
        if(trim((string)($snapshot['covered_serial']??''))!=='')return 'serial';
        return $itemId?'item':'service';
    }
    public static function label(array $snapshot,$itemId=null): string {return self::LABELS[self::of($snapshot,$itemId)];}
}
