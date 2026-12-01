<?php
namespace App\Http\Controllers;
use App\Services\CcsR59EmailEnrollment;
use Illuminate\Http\Request;
final class CcsR59WebhookController extends Controller {
    public function receive(Request $r) {
        $secret=CcsR59EmailEnrollment::secret();
        if(!$secret)return response('',503);
        $raw=$r->getContent();
        if(!CcsR59EmailEnrollment::signatureValid($raw,(string)$r->header('YCloud-Signature'),$secret,time()))return response('',401);
        $event=json_decode($raw,true,32);
        if(!is_array($event))return response('',400);
        // R60: inbound email confirmation is retired; acknowledge signed legacy events without changing customer data.
        return response('',204);
    }
}
