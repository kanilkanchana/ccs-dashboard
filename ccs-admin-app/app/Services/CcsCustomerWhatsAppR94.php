<?php
namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/** Explicit transactional-notification opt-in collected during the authorized customer save. */
final class CcsCustomerWhatsAppR94
{
    private function number(?string $value): ?string
    {
        try { return CcsYCloud::phone((string)$value); }
        catch (RuntimeException $e) { return null; }
    }

    public function save(Request $request, int $id, ?object $before = null): void
    {
        $bag = $before ? 'customerEdit' : 'default';
        $marker = $request->input('r95_wa_present');
        $compact = $marker !== null;
        $fail = static function (string $message) use ($bag,$compact): never {
            throw ValidationException::withMessages([($compact?'r95_wa_enabled':'r94_wa_action')=>$message])->errorBag($bag);
        };
        if ($compact) {
            if ($marker !== '1') $fail('Invalid WhatsApp preference. Reload and try again.');
            $enabled = $request->input('r95_wa_enabled');
            if ($enabled !== null && $enabled !== '1') $fail('Choose a valid WhatsApp preference.');
            $action = $enabled === '1' ? 'allow' : 'revoke';
        } else {
            $action = $request->input('r94_wa_action') ?? 'keep';
        }
        if (!is_string($action) || !in_array($action, ['keep','allow','revoke'], true)) $fail('Choose a valid WhatsApp consent option.');
        if (!$compact && !$before && $action==='revoke') $fail('Choose whether the new customer agreed to WhatsApp notifications.');
        $customer = DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->first(['id','customer_code','whatsapp']);
        if (!$customer) $fail('Customer record is unavailable.');
        $auto = app(CcsNotificationAutomation::class);
        $existing = $auto->consent($customer);
        $changed = $before && ($this->number($before->whatsapp??null)!==$this->number($customer->whatsapp??null) ||
            ($this->number($before->whatsapp??null)===null && trim((string)($before->whatsapp??''))!==trim((string)($customer->whatsapp??''))));
        $actor = (int)$request->user('web')->id;
        try {
            if ($action==='allow') {
                $number = $this->number($customer->whatsapp??null);
                if (!$number) $fail('Enter a valid saved WhatsApp number before confirming consent.');
                // Do not move the audit/payment consent cutoffs when consent is already valid.
                if ($auto->consentValid($customer) && !$changed) return;
                if ($compact) {
                    $confirmed = $request->input('r95_wa_confirmed_phone');
                    if (!is_string($confirmed) || strlen($confirmed)>30 || $this->number($confirmed)!==$number) {
                        $fail('Confirm the customer agreed to WhatsApp updates at the saved number, or turn updates off.');
                    }
                }
                $auto->setConsent($customer->customer_code,true,$actor,$number);
                app(CcsAdministration::class)->audit($actor,'customer_whatsapp_consent_recorded','customer',$id,['source'=>'customer_form_r94']);
            } elseif ((($action==='revoke' || $changed) && ($existing['enabled']??false)===true)
                || ($compact && $action==='revoke' && ($existing['enabled']??null)!==false)) {
                $auto->setConsent($customer->customer_code,false,$actor);
                app(CcsAdministration::class)->audit($actor,'customer_whatsapp_consent_revoked','customer',$id,['source'=>'customer_form_r94','number_changed'=>(bool)$changed]);
            }
        } catch (RuntimeException $e) {
            if (get_class($e)!==RuntimeException::class) throw $e;
            $fail($e->getMessage());
        }
    }
}
