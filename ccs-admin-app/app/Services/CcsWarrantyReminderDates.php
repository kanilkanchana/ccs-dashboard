<?php
namespace App\Services;

/** Pure date logic, evaluated using the Sri Lankan calendar. */
final class CcsWarrantyReminderDates
{
    public static function stage(string $starts, string $expires, string $today): ?string
    {
        $tz=new \DateTimeZone('Asia/Colombo');
        $date=fn($value)=>\DateTimeImmutable::createFromFormat('!Y-m-d',$value,$tz);
        $start=$date($starts);$end=$date($expires);$now=$date($today);
        if(!$start||!$end||!$now||$now<$start||$now>=$end)return null;
        $previous=$end->modify('first day of previous month');
        $month=$previous->setDate((int)$previous->format('Y'),(int)$previous->format('m'),min((int)$end->format('d'),(int)$previous->format('t')));
        // Catch up only the most recent milestone; never send expired or future-start cards.
        foreach(['day'=>$end->modify('-1 day'),'week'=>$end->modify('-7 days'),'month'=>$month] as $stage=>$trigger){
            if($trigger>=$start&&$now>=$trigger)return $stage;
        }
        return null;
    }
}
