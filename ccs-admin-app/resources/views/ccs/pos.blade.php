@extends('ccs.layout')
@section('title', __('Item invoice · POS'))
@section('body-class', 'r3-pos-page')
@section('content')
<div class="eyebrow">{{ __('SALES') }}</div><div class="heading"><div><h1>{{ __('Item invoice · POS') }}</h1><p>{{ __('Sell inventory items to customers and prepare invoices for payment finalization.') }}</p></div><div class="actions"><a class="btn" href="{{ route('ccs.payments.index') }}">{{ __('Credit & Sales') }}</a><button class="btn" type="button" data-r3-clear-cart>{{ __('Clear cart') }}</button></div></div>
<div class="ccs-pos r3-pos" id="ccsPos"><form method="POST" action="{{ route('ccs.pos.save') }}" id="posForm" class="pos-layout" data-r7-pos-form novalidate>@csrf<div class="pos-left"><section class="card v70-job-queue" id="r3CustomerCard"><div class="cardhead"><div><h2>{{ __('Customer') }}</h2><p>{{ __('Search a registered customer, vehicle or Job Card. Only unbilled Ready / Completed jobs can be selected.') }}</p></div></div><div class="cardbody"><!-- CCS_WALKIN_R1_UI -->
<div class="ccs-sale-modes" role="group" aria-label="{{ __('Sale type') }}">
 <label><input type="radio" name="ccs_pos_sale_mode" value="registered" checked><span>{{ __('Registered / Job') }}</span></label>
 <label><input type="radio" name="ccs_pos_sale_mode" value="walkin"><span>{{ __('Walk-in Parts Sale') }}</span></label>
</div>
<div id="ccsWalkinInfo" hidden><!-- CCS_COUNTER_REGISTERED_R2_UI --><!-- CCS_COUNTER_CHECKOUT_R3_UI --><!-- CCS_COUNTER_AUTO_SELECT_R4 --><!-- CCS_COUNTER_IDENTITY_R5_UI --><p class="pos-hint">{{ __('Sell eligible parts without a Job Card. Registered and unregistered customers are accepted.') }}</p><div id="ccsCounterOptions" class="ccs-counter-options"><label for="ccsCounterSearch">{{ __('Search registered customer (optional)') }}</label><input id="ccsCounterSearch" type="search" autocomplete="off" maxlength="150" placeholder="{{ __('Search name, customer ID, phone or NIC') }}"><div id="ccsCounterResults" hidden></div><div id="ccsCounterChosen" hidden></div><button type="button" class="pos-small" id="ccsCounterRemove" hidden>{{ __('Remove customer selection') }}</button><p id="ccsCounterStatus" class="pos-hint" role="status"></p><small>{{ __('Leave search empty for an unregistered buyer. Name and phone / WhatsApp are required at checkout. NIC and address are optional.') }}</small></div></div>
<div id="r3Registered"><div class="pos-job-row"><div><label for="openJobPicker">{{ __('Search Customer (Name, Plate Number, or Phone) *') }}</label><input id="openJobPicker" autocomplete="off" maxlength="150" aria-expanded="false" aria-controls="inlineJobResults" aria-autocomplete="list" placeholder="{{ __('Customer name, ID, NIC, phone, plate or job number') }}"><div id="inlineJobDropdown" class="r23-job-dropdown" hidden><div id="inlineJobResults"></div><p id="inlineJobMessage" role="status"></p></div><button id="restoreJobSelection" type="button" class="pos-small" hidden>{{ __('Keep previous job') }}</button><p id="selectedJobText" class="pos-hint">{{ __('No customer / vehicle selected') }}</p>
 <div class="pos-hint" style="display:flex;gap:12px;flex-wrap:wrap"><a href="{{ route('ccs.jobs',['new'=>1]) }}">{{ __('+ New Repair Job') }}</a><a href="{{ route('ccs.customers',['register'=>1]) }}">{{ __('+ Register Customer / Vehicle') }}</a></div>
 <select id="jobPick" name="repair_job_id" hidden aria-hidden="true"><option value="">{{ __('Choose a repair job') }}</option>@foreach($jobs as $job)<option value="{{ $job->id }}" @disabled(!\App\Services\CcsJobBillingGate::allowed($job->status??null)) @selected(\App\Services\CcsJobBillingGate::allowed($job->status??null) && ($preselectedJob->id ?? old('repair_job_id')) == $job->id)>{{ $job->registration_number }} · {{ $job->customer_name }} · {{ $job->phone }} · {{ $job->job_number }}</option>@endforeach</select></div></div>

 <div class="pos-cust-summary" id="v71SelectedCustomer" hidden aria-live="polite"></div><details class="r3-ready-jobs"><summary>{{ __('Job Cards') }} · {{ __('Not billed') }}</summary><button type="button" class="btn small" id="v70RefreshQueue">{{ __('Refresh') }}</button><div class="v70-queue-tabs"><button type="button" data-queue-filter="ready" class="active">{{ __('Ready') }} / {{ __('Completed') }}</button><button type="button" data-queue-filter="service">{{ __('In Service') }}</button></div><p class="v70-queue-hint">{{ __('Ready or Completed jobs without an invoice can be billed. Draft or finalized invoices are excluded.') }}</p><div id="v70JobQueue"></div><a class="btn secondary" href="{{ route('ccs.jobs') }}">{{ __('Job Cards') }} →</a></details></div></div></section><section class="card pos-catalog" aria-label="Parts and services">
 <div class="cardhead"><div><h2>{{ __('Inventory items') }}</h2><p class="pos-hint">{{ __('Search by Item Code, name, barcode, or serial, then click an item to add it.') }}</p></div><button type="button" class="pos-small" id="openManualEntry">{{ __('+ Add Service / New Part') }}</button></div>
 <div class="cardbody">
 @if($stockEnabled)
 <div class="scan-bar pos-stock-search pos-catalog-search"><input data-input-english id="stockQuery" placeholder="{{ __('Search part, code or serial') }}" maxlength="150" autocomplete="off"><button type="button" class="pos-small" id="scanStock">{{ __('Scan Barcode / QR') }}</button><button type="button" class="pos-small" id="stockSearch">{{ __('Search') }}</button></div>
 <div class="pos-catalog-tabs" role="group" aria-label="Stock filters"><button type="button" data-stock-filter="all" class="active">{{ __('All Parts') }}</button><button type="button" data-stock-filter="serial">{{ __('Serialized Parts') }}</button><button type="button" data-stock-filter="quantity">{{ __('Other Parts') }}</button><span id="catalogCount"></span></div>
 @endif
 <div class="pos-catalog-body">
 <details id="manualEntry" class="pos-manual-entry" @if(!$stockEnabled) open @endif><summary>{{ __('+ Add Service / New Part') }}</summary>
 <label for="entryType">{{ __('Entry Type') }}</label><select id="entryType"><option value="service">{{ __('Service / Labour') }}</option><option value="manual_part">{{ __('New / Manual Part') }}</option><option value="customer_supplied">{{ __('Customer Supplied Part') }}</option></select>
 <div id="manualSerialRow" hidden><label for="entrySerial">{{ __('Actual Serial Number') }}</label><div class="pos-stock-search"><input id="entrySerial" maxlength="100" autocomplete="off"><button type="button" class="pos-small" id="scanManual">{{ __('Scan Barcode / QR') }}</button></div><small>{{ __('Customer supplied/manual parts do not reduce shop stock. Use the actual serial label, not just a model barcode.') }}</small></div>
 <div id="partRequirementOptions"><label><input type="checkbox" id="entryRequiresSerial" style="width:auto"> {{ __('This part has a serial number') }}</label><label><input type="checkbox" id="entryIsModule" style="width:auto"> {{ __('Battery Module — serial and job voltage required') }}</label><div class="pos-row"><label>{{ __('Module Position') }}<input id="entryModulePosition" type="number" min="1" max="100"></label><label>{{ __('Measured Voltage (V)') }}<input id="entryModuleVoltage" type="number" min="0" max="99999.999" step="0.001"></label></div><small>{{ __('For modules, enter readings here or save them in the Battery Job Card.') }}</small></div>
 <details id="manualMetadata"><summary>{{ __('More Part Details (optional)') }}</summary>
 <div class="pos-meta-row"><div><label for="entryYear">{{ __('Item Year (optional)') }}</label><input id="entryYear" type="text" maxlength="50" placeholder="e.g. 2007 / 2008"></div><div><label for="entryCondition">{{ __('Condition (optional)') }}</label><input id="entryCondition" list="itemConditionOptions" type="text" maxlength="80" placeholder="e.g. Recon / Brand New"></div><div><label for="entrySupplier">{{ __('Supplier (optional)') }}</label><input id="entrySupplier" type="text" maxlength="150" placeholder="{{ __('Supplier name') }}"></div></div>
 </details>
 <div class="pos-row"><div><label for="entryDesc">{{ __('Service / Part') }}</label><input id="entryDesc" type="text" maxlength="200" placeholder="e.g. Battery module replacement" autocomplete="off"></div><div><label for="entryQty">{{ __('Qty') }}</label><input id="entryQty" type="number" min="0.01" max="10000" step="0.01" value="1"></div><div><label for="entryPrice">{{ __('Unit price (Rs.)') }}</label><input id="entryPrice" type="number" min="0" max="99999999" step="0.01" value="0"></div><button class="pos-add" type="button" id="addItem">{{ __('+ Add') }}</button></div>  
 <datalist id="itemConditionOptions"><option value="Recon"><option value="Brand New"><option value="Used"></datalist>
 <p class="pos-hint">{{ __('Enter Year, Condition and Supplier before clicking + Add. These details are saved with each item.') }}</p>
 </details>

 @if($stockEnabled)
 <div id="stockCards" class="pos-catalog-grid pos-product-grid" aria-live="polite"></div>
 <p id="stockPickerMessage" class="pos-hint" role="status">{{ __('Loading available parts…') }}</p>
 <a id="stockMissingLink" href="{{ route('ccs.stock') }}" target="_blank" rel="noopener" hidden>{{ __('Register a New Shop Part') }} →</a>
 @else
 <p class="pos-hint">{{ __('Stock selection is disabled. Add a service or manual part above, or enable stock in Parts & Stock.') }}</p><a href="{{ route('ccs.stock') }}">{{ __('Parts & Stock') }} →</a>
 @endif
 </div>
 @if($stockEnabled)
 <dialog id="stockSelectDialog" class="pos-stock-dialog"><div class="dialog-top"><h2 id="stockSelectName">{{ __('Select Part') }}</h2><button type="button" class="pos-small" id="closeStockSelect">{{ __('Close') }}</button></div>
 <select id="stockPart" hidden aria-hidden="true"><option value=""></option></select>
 <div id="stockSerialMethodRow" hidden><label for="stockSerialMethod">{{ __('Unit Number Entry') }}</label><select id="stockSerialMethod"><option value="new">{{ __('Enter number from opened pack') }}</option><option value="saved">{{ __('Select a saved unit number') }}</option></select></div><div id="stockSealedRow" hidden><label for="stockSealedSerial">{{ __('Serial inside pack — enter actual serial after opening') }}</label><textarea data-input-english id="stockSealedSerial" maxlength="2100" rows="2" autocomplete="off" placeholder="One serial per unit / line"></textarea><small>{{ __('Enter one serial per unit / line. Shift+Enter adds another line; Enter adds to cart.') }}</small></div><div id="stockSerialRow" hidden><label for="stockUnit">{{ __('Select Unit Number') }}</label><select id="stockUnit"></select></div>
 <div id="stockModuleFields" hidden><div class="pos-row"><div><label for="stockModulePosition">{{ __('Module Position') }}</label><input id="stockModulePosition" type="number" min="1" max="100" step="1"></div><div><label for="stockModuleVoltage">{{ __('Measured Voltage (V)') }}</label><input id="stockModuleVoltage" type="number" min="0" max="99999.999" step="0.001"></div></div><p id="stockModuleHint" class="pos-hint">{{ __('Enter readings here if they are not saved in the Job Card.') }}</p></div>
 <div class="pos-stock-search"><div><label for="stockQuantity">{{ __('Quantity') }}</label><input id="stockQuantity" type="number" min="1" max="10000" value="1"></div><div><label>{{ __('Selling Price (Rs.)') }}</label><strong id="stockPrice">—</strong></div></div>
 <p id="stockWarranty" class="pos-hint"></p><p id="stockSelectMessage" class="pos-toast" role="status"></p><button type="button" id="addStockPart" class="pos-primary" style="margin-top:16px">{{ __('Add Selected Part') }}</button>
 </dialog>
 @endif
 </div></section><section class="card pos-current" aria-label="Current sale">
 <div class="cardhead"><div><h2>{{ __('Cart') }}</h2><p>{{ __('Adjust quantities or select Battery Module serials / sealed packs below') }}</p></div><div class="inline pos-cart-heading"><span id="cartCount">0 {{ __('items') }}</span><button type="button" class="pos-small" id="clearItems">{{ __('Clear') }}</button></div>
</div><div class="cardbody"><div class="pos-toast" id="posMessage" role="alert"></div>
 <div class="pos-items"><div id="itemRows" class="pos-cart-list" aria-live="polite"></div></div>
 <div id="postLines"></div><!-- CCS_CART_CLEANUP_R6 --><input type="hidden" name="initial_request_token" value="{{ old('initial_request_token',(string) Illuminate\Support\Str::uuid()) }}">  

 </div></section><section class="card"><div class="cardhead"><div><h2>{{ __('Recent item invoices') }}</h2><p>{{ __('Saved POS invoices appear here') }}</p></div><a class="btn small" href="{{ route('ccs.payments.index') }}">{{ __('Payment Finalization') }}</a></div><div class="tablewrap"><table class="tbl"><thead><tr><th>{{ __('Invoice') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Total (LKR)') }}</th><th>Paid (LKR)</th><th>Outstanding (LKR)</th><th>{{ __('Status') }}</th><th>{{ __('Actions') }}</th></tr></thead><tbody>@forelse(collect($dueInvoices)->take(10) as $inv)<tr><td><a class="link" href="{{ route('ccs.invoices.show',$inv->id) }}">{{ $inv->invoice_number }}</a></td><td>{{ $inv->customer_name }}<span class="sub">{{ $inv->registration_number }}</span></td><td>{{ number_format($inv->total_lkr,2) }}</td><td>{{ number_format(max(0,round((float)$inv->total_lkr-(float)$inv->balance,2)),2) }}</td><td>{{ number_format($inv->balance,2) }}</td><td><span class="badge {{ $inv->status==='draft'?'orange':($inv->balance>0?'red':'green') }}">{{ __(ucfirst(str_replace('_',' ',$inv->status))) }}</span></td><td><a class="btn small" href="{{ route('ccs.invoices.show',$inv->id) }}">{{ __('View') }}</a></td></tr>@empty<tr><td colspan="7"><div class="empty">{{ __('No matching records') }}</div></td></tr>@endforelse</tbody></table></div></section></div><aside class="card pos-sticky pos-summary" aria-label="{{ __('Invoice summary') }}"><div class="cardhead"><div><h2>{{ __('Invoice summary') }}</h2><p>{{ __('Discounts, payment method & credit loan') }}</p></div></div><div class="cardbody pos-cart-footer">
 <div class="pos-money"><span>{{ __('Subtotal') }}</span><strong id="subtotalText">Rs. 0.00</strong></div>
 <div id="r51PaymentFields" class="r49-discount-fields"><div class="r51-field-row"><div><label for="r48DiscountPercent">{{ __('Discount (%)') }}</label><div class="r49-percent-wrap"><input id="r48DiscountPercent" name="discount_percent" type="number" min="0" max="100" step="0.01" required inputmode="decimal" value="{{ old('discount_percent','') }}" autocomplete="off" aria-describedby="r49DiscountAmount"><span aria-hidden="true">%</span></div><input name="discount" id="discount" type="hidden" value="{{ old('discount',0) }}"></div><div><label for="givenMoney">{{ __('Amount given (Rs.)') }}</label><input id="givenMoney" name="initial_received" type="number" min="0" step="0.01" value="{{ old('initial_received',0) }}"></div></div><div id="r49DiscountAmount" class="r49-discount-result" aria-live="off"></div></div>
<style id="r51-pos-summary-style">
/* R51: two explicit columns independent of the old POS auto-fit layout. */
#ccsPageContent #ccsPos .pos-summary .pos-cart-footer{grid-template-columns:minmax(0,1fr)!important;min-width:0;}
#ccsPageContent #ccsPos #r51PaymentFields{display:block!important;grid-column:1/-1!important;width:100%!important;min-width:0!important;max-width:none!important;box-sizing:border-box;container-type:inline-size;margin:8px 0 0!important;}
#ccsPageContent #ccsPos #r51PaymentFields .r51-field-row{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;grid-auto-flow:row!important;gap:12px!important;align-items:end!important;width:100%!important;min-width:0!important;max-width:none!important;}
#ccsPageContent #ccsPos #r51PaymentFields .r51-field-row>div{display:block!important;width:100%!important;max-width:none!important;min-width:0!important;box-sizing:border-box;}
#ccsPageContent #ccsPos #r51PaymentFields label{display:block!important;line-height:1.35;margin:0 0 7px!important;overflow-wrap:anywhere;font-weight:600;}
#ccsPageContent #ccsPos #r51PaymentFields input:not([type=hidden]){display:block!important;width:100%!important;max-width:none!important;min-width:0!important;height:max(44px,2.8em)!important;min-height:44px!important;box-sizing:border-box!important;margin:0!important;padding:8px 12px!important;line-height:1.25!important;border:1px solid var(--line,#3c3c43);border-radius:8px;background:var(--panel,#18181b);color:var(--ink,inherit);}
#ccsPageContent #ccsPos #r51PaymentFields input[type=hidden]{display:none!important;}
#ccsPageContent #ccsPos #r51PaymentFields .r49-percent-wrap{position:relative!important;width:100%!important;min-width:0!important;}
#ccsPageContent #ccsPos #r51PaymentFields #r48DiscountPercent{padding-inline-end:2.6em!important;appearance:textfield;-moz-appearance:textfield;}
#ccsPageContent #ccsPos #r51PaymentFields #r48DiscountPercent::-webkit-inner-spin-button,#ccsPageContent #ccsPos #r51PaymentFields #r48DiscountPercent::-webkit-outer-spin-button{-webkit-appearance:none;margin:0;}
#ccsPageContent #ccsPos #r51PaymentFields .r49-percent-wrap span{position:absolute;inset-inline-end:12px;top:50%;transform:translateY(-50%);pointer-events:none;color:var(--muted);font-weight:600;}
#ccsPageContent #ccsPos #r51PaymentFields #r49DiscountAmount{display:block!important;margin:9px 0 0!important;width:100%;line-height:1.4;color:var(--muted);font-size:.86em;overflow-wrap:anywhere;}
#ccsPageContent #ccsPos #r51PaymentFields #r49DiscountAmount[data-invalid=true]{color:var(--danger,#e56c3a);}
@container(max-width:315px){#ccsPageContent #ccsPos #r51PaymentFields .r51-field-row{grid-template-columns:minmax(0,1fr)!important;}}
@media(max-width:360px){#ccsPageContent #ccsPos #r51PaymentFields .r51-field-row{grid-template-columns:minmax(0,1fr)!important;}}
</style>
 <input type="hidden" name="displayed_tax_rate_bps" id="ccsPosTaxRate" value="{{ config('ccs_finance.pos_tax_rate_bps', 0) }}">
 @if(config('ccs_finance.pos_tax_rate_bps', 0) > 0)
 <div class="pos-money"><span>{{ __('Tax') }}</span><strong id="ccsPosTaxAmount">Rs. 0.00</strong></div>
 @endif
 <div class="pos-total"><div class="pos-money"><span>{{ __('Grand Total') }}</span><strong id="grandText">Rs. 0.00</strong></div></div>
 <div class="r22-pos-breakdown" aria-live="polite"><div class="pos-money"><span>Amount given</span><strong id="r22Given">Rs. 0.00</strong></div><div class="pos-money"><span>Payment to apply</span><strong id="r22Applied">Rs. 0.00</strong></div><div class="pos-money" id="changeRow"><span id="changeLabel">Change to customer</span><strong id="changeText">Rs. 0.00</strong></div><div class="pos-money" id="r22DueRow"><span>Outstanding after payment</span><strong id="r22Due">Rs. 0.00</strong></div><small id="r22PaymentNote" class="pos-hint" role="status">Payment is recorded only after finalizing.</small></div>
<label class="pos-loan-box pos-credit-switch" for="isCreditSaleCheckbox"><input type="checkbox" id="isCreditSaleCheckbox" name="is_credit_sale" value="1"><span>{{ __('Give on Loan (Credit)') }}</span></label>

 <div class="v71-methods"><label for="initialMethod">{{ __('Payment Method') }}</label><select id="initialMethod" name="initial_method"><option value="cash">{{ __('Cash') }}</option><option value="card" @selected(old('initial_method')==='card')>{{ __('Card') }}</option><option value="bank_transfer" @selected(old('initial_method')==='bank_transfer')>{{ __('Bank Transfer') }}</option><option value="other" @selected(old('initial_method')==='other')>{{ __('Other') }}</option></select><details class="v72-payment-ref"><summary>{{ __('Reference (optional)') }}</summary><label for="initialReference">{{ __('Reference (optional)') }}</label><input id="initialReference" name="initial_reference" maxlength="100" value="{{ old('initial_reference') }}" placeholder="{{ __('Receipt / transfer ref') }}"></details></div>
 <details class="v72-checkout-extra"><summary>{{ __('More Details (optional)') }}</summary>
 <p class="pos-subtext">{{ __('Review the amount on the next screen. Payment is recorded only after finalization.') }}</p>
 <div class="pos-row" style="margin-bottom:10px"><label for="invoiceLanguage">{{ __('Invoice Language') }}</label><select name="invoice_locale" id="invoiceLanguage" aria-label="Invoice language">
@foreach(config('ccs_admin.locales') as $code=>$label)
<option value="{{ $code }}" @selected(old('invoice_locale',app(\App\Services\CcsAdministration::class)->preferences(auth()->id())['invoice_locale'])===$code)>{{ $label }}</option>
@endforeach
</select></div>
</details>
<div id="ccs-pos-finalize-feedback" hidden role="alert">
    <p>{{ __(app()->getLocale() === 'si_LK' ? 'අවසන් කිරීමට පෙර පාරිභෝගිකයා සහ වැඩ කාඩ්පත තෝරන්න.' : 'Select the registered customer’s exact Ready / Completed Job Card.') }}</p>
    <button type="button" class="pos-small" id="ccs-finalize-choose-job">{{ __(app()->getLocale() === 'si_LK' ? 'වැඩ කාඩ්පත තෝරන්න' : 'Select Job Card') }}</button>
</div><style>
#ccs-pos-paid-confirmation {display:grid;justify-items:center;gap:12px;padding:24px 12px;color:#22c55e;text-align:center}
#ccs-pos-paid-confirmation[hidden], #ccsPos .ccs-pos-paid-footer > :not(#ccs-pos-paid-confirmation) {display:none!important}
#ccs-pos-paid-confirmation svg {width:76px;height:76px;animation:ccs-paid-in .32s ease-out both}
#ccs-pos-paid-confirmation strong {font-size:20px}
.ccs-pos-paid-closing {animation:ccs-paid-out .36s ease-in both}
@keyframes ccs-paid-in {from{opacity:0;scale:.7}to{opacity:1;scale:1}}
@keyframes ccs-paid-out {to{opacity:0;translate:0 12px}}
@media(prefers-reduced-motion:reduce){
 #ccs-pos-paid-confirmation svg,.ccs-pos-paid-closing {animation:none}
}
</style>
<section id="ccs-pos-paid-confirmation" role="status" hidden>
    <svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><circle cx="32" cy="32" r="28" stroke="currentColor" stroke-width="4"/><path d="m19 33 9 9 18-20" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <strong>{{ in_array(app()->getLocale(), ['si','si_LK'], true) ? 'සම්පූර්ණ මුදල ගෙවා ඇත' : 'Paid in full' }}</strong>
    <span id="ccs-pos-paid-reference"></span>
</section>
<p id="ccs-pos-submit-status" class="notice danger" role="alert" hidden></p><div class="pos-actions"><button type="button" class="btn pos-action" id="previewBtn">{{ __('Preview Invoice') }}</button><button type="button" class="btn primary pos-primary" id="saveBtn" form="posForm">{{ __('Save invoice / Review payment') }}</button></div>
 </div>
 <input type="hidden" id="finalNic" name="credit_nic"><input type="hidden" id="finalAddress" name="credit_address"><input type="hidden" id="finalEmail" name="credit_email"><input type="hidden" id="ccsWalkinName" name="walkin_customer_name"><input type="hidden" id="ccsWalkinPhone" name="walkin_customer_phone"><input type="hidden" id="ccsWalkinConfirmed" name="walkin_credit_confirmed" value="0"><input type="hidden" id="ccsCounterCustomerId" name="walkin_registered_customer_id" value="">
 </aside></form>
<!-- CREDIT CONFIRMATION MODAL -->
 <div class="pos-layer" id="creditConfirmModal" role="dialog" aria-modal="true">
    <div class="pos-dialog" style="width: min(500px, 100%);">
        <header style="margin-bottom: 15px;">
            <h2 style="color: #ffcc00;">{{ __('Customer Details / Checkout') }}</h2>
            <button class="pos-small" type="button" data-close="creditConfirmModal" style="background: #62262b; border: 1px solid #ffaaaa; color: #fff;">{{ __('✕ Cancel') }}</button>
        </header>

        <p id="ccsCheckoutIntro" style="color: #a9c9c1; font-size: 13px; margin-bottom: 15px;">කරුණාකර ණයට භාණ්ඩ ලබාගන්නා පාරිභෝගිකයාගේ විස්තර තහවුරු කරන්න.</p>

        <div style="margin-bottom: 15px;">
            <label style="color: #b4f6c8; font-size: 12px; margin-bottom: 5px; display: block;">{{ __('Customer Name') }}</label>
            <input type="text" id="modalCustName" readonly maxlength="150" autocomplete="name" style="width:100%">
        </div>

        <div id="ccsWalkinPhoneRow" style="margin-bottom:15px" hidden>
            <label for="modalWalkinPhone">{{ __('Phone / WhatsApp Number') }}</label>
            <input type="tel" id="modalWalkinPhone" maxlength="30" autocomplete="tel" placeholder="0771234567 / +94771234567" style="width:100%">
        </div>
        <p id="ccsWalkinCreditHint" class="pos-hint" hidden>{{ __('Customer details are saved to this invoice, not to the shared Walk-in profile.') }}</p>
        <div style="margin-bottom: 15px;">
            <label style="color: #b4f6c8; font-size: 12px; margin-bottom: 5px; display: block;">{{ __('NIC Number (optional)') }}</label>
            <input type="text" id="modalNic" maxlength="20" placeholder="Eg: 200312345678 or 981234567V" style="width: 100%; border: 1px solid #ffcc00;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label style="color: #b4f6c8; font-size: 12px; margin-bottom: 5px; display: block;">{{ __('Email Address') }} {{ \App\Services\CcsFeaturesR87::on('require_email') ? '*' : __('(optional)') }}</label>
            <input type="email" id="modalEmail" maxlength="254" autocomplete="email" @required(\App\Services\CcsFeaturesR87::on('require_email')) placeholder="customer@example.com" style="width: 100%; border: 1px solid #ffcc00;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="color: #b4f6c8; font-size: 12px; margin-bottom: 5px; display: block;">{{ __('Address *') }}</label>
            <input type="text" id="modalAddress" required maxlength="500" placeholder="Enter full address" style="width: 100%; border: 1px solid #ffcc00;">
        </div>

        <button type="button" id="confirmCreditBtn" class="pos-primary" style="width: 100%; background: #a1ecb7; color: #062019; font-size: 14px; padding: 12px;">{{ __('Next & Checkout') }}</button>

    </div>
 </div>

 <!-- DUE BILLS / PAYMENT FINALIZATION MODAL -->
 <div class="pos-layer" id="dueBillsModal" role="dialog" aria-modal="true">
    <div class="pos-dialog large-dialog" id="printableModalContent">
        <header style="margin-bottom: 15px; flex-shrink: 0;">
            <h2 style="color: #ffcc00;">Finalization & Payment Menu</h2>
            <div style="display: flex; gap: 8px;" class="no-print">
                <a class="pos-small" id="d_print_receipt" href="#" target="_blank" rel="noopener" aria-disabled="true" style="background:#ffcc00;color:#000;pointer-events:none;opacity:.5">🖨 Print &amp; email receipt</a><span id="r19-pos-print-status" class="muted" role="status" aria-live="polite"></span>
                <button class="pos-small" type="button" data-close="dueBillsModal" style="background: #62262b; border: 1px solid #ffaaaa; color: #fff;">✕ Close</button>
            </div>
        </header>

        <div style="display: grid; grid-template-columns: 0.8fr 1.2fr; gap: 20px; flex: 1; min-height: 0; overflow: hidden;">
            
            <div style="display: flex; flex-direction: column; height: 100%; overflow: hidden;">
                <div style="margin-bottom: 10px;" class="no-print">
                    <input type="text" id="dueSearchInput" placeholder="Search by name, plate or invoice..." style="width: 100%; border: 1px solid #ffcc00;" onkeyup="filterDueList()">
                </div>

                <div style="background: #091b1c; border: 1px solid #284c4b; border-radius: 8px; padding: 15px; flex: 1; overflow-y: auto;" id="dueListContainer">
                    @if(isset($dueInvoices) && count($dueInvoices) > 0)
                        @foreach($dueInvoices as $di)
                        <div class="due-list-item" 
                             data-search="{{ strtolower($di->invoice_number.' '.$di->customer_name.' '.$di->registration_number) }}"
                             onclick="selectDueInvoice(this, '{{ route('ccs.invoices.show', $di->id) }}', '{{ number_format($di->total_lkr, 2) }}', '{{ number_format($di->balance, 2) }}', '{{ base64_encode(json_encode($di->items)) }}', '{{ base64_encode(json_encode($di->payments_history)) }}')">
                            
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                                <div style="font-weight: bold; color: #fff; font-size: 14px;">{{ $di->customer_name }}</div>
                                <div>
                                    @if($di->status === 'draft')
                                        <span class="badge-draft">Draft</span>
                                    @elseif($di->balance <= 0)
                                        <span class="badge-done">{{ __('Paid') }}</span>
                                    @else
                                        <span class="badge-due">{{ __('Due') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div style="font-size: 12px; color: #a9c9c1;">{{ $di->registration_number }} | {{ $di->invoice_number }}</div>
                        </div>
                        @endforeach
                    @else
                        <div class="pos-empty">No invoices found.</div>
                    @endif
                </div>
            </div>

            <div style="display: flex; flex-direction: column; height: 100%; background: #0c202a; border: 1px solid #1a3c5c; border-radius: 8px; padding: 15px; overflow-y: auto;">
                
                <div id="dueDetailsEmpty" style="color: #9dbcb5; text-align: center; margin-top: auto; margin-bottom: auto; font-size: 14px;">
                    Select a history item from the left to view details
                </div>
                
                <div id="dueDetailsContent" style="display: none; flex-direction: column; height: 100%;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;" class="no-print">
                        <span class="due-label" style="margin:0;">Invoice Info</span>
                        <button type="button" class="pos-small" style="padding: 4px 10px; font-size: 11px; background: #244640; border-radius: 4px;" onclick="unselectDue()">← Back (Clear)</button>
                    </div>

                    <div style="display: flex; gap: 15px; flex-shrink: 0; margin-bottom: 15px;">
                        <div class="detail-box" style="flex: 1; margin-bottom: 0;">
                            <span class="detail-box-label">Date of money (Payments)</span>
                            <div id="d_payment_history" style="flex: 1; max-height: 100px; overflow-y: auto;"></div>
                        </div>
                        <div class="detail-box" style="flex: 1; margin-bottom: 0;">
                            <span class="detail-box-label">Date of next given day</span>
                            <div id="d_next_date" style="font-size: 15px; font-weight: bold; color: #a4eac1;">(Not scheduled)</div>
                        </div>
                    </div>
                    
                    <div class="detail-box" style="flex: 1; overflow-y: auto; display: flex; flex-direction: column; border-color: #335e58; min-height: 120px;">
                        <span class="detail-box-label" style="color: #ffcc00; margin-bottom: 10px;">Transaction Receipt (Items)</span>
                        <div id="d_receipt_items" style="flex: 1;"></div>
                    </div>
                    
                    <div style="margin-top: 10px; display: flex; gap: 15px; flex-shrink: 0;">
                        <div class="detail-box" style="flex: 1; border-color: #367a57; margin-bottom: 0;">
                            <span class="detail-box-label">Total</span>
                            <div id="d_total" style="font-size: 18px; font-weight: bold; color: #b5f5c9;">-</div>
                        </div>
                        
                        <div class="detail-box" style="flex: 1; border-color: #62262b; margin-bottom: 0;">
                            <span class="detail-box-label" style="color: #ffaaaa;">Dev / Due</span>
                            <div id="d_due" style="font-size: 20px; font-weight: bold; color: #ffaaaa;">-</div>
                        </div>
                    </div>

                    <a href="#" id="d_finalize_btn" class="no-print" style="background: #ffcc00; color: #000; padding: 12px; font-size: 15px; font-weight: bold; text-decoration: none; border-radius: 8px; margin-top: 15px; text-align: center; width: 100%; transition: 0.2s; flex-shrink: 0;">
                        Finalize / Go to Full Page →
                    </a>
                </div>
            </div>
        </div>
    </div>
 </div>

 <div class="pos-layer" id="previewLayer" role="dialog" aria-modal="true" aria-labelledby="previewHeading"><div class="pos-dialog"><header><h2 id="previewHeading">Invoice Preview · Unsaved</h2><button class="pos-small" type="button" data-close="previewLayer">✕ Close</button></header><div id="previewBody"></div><div class="pos-dialog-actions"><button type="button" class="pos-action" style="width:auto" data-close="previewLayer">Back to Edit</button><button type="button" class="pos-primary" id="previewSave">Save Draft</button></div></div></div>  
</div>  


<dialog id="jobPickerDialog" class="fast-pos-dialog" aria-labelledby="jobPickerTitle"><div class="dialog-top"><h2 id="jobPickerTitle">{{ __('Search Customer / Vehicle') }}</h2><button type="button" id="closeJobPicker">{{ __('Close') }}</button></div><input id="jobPickerSearch" placeholder="{{ __('Customer name, ID, NIC, phone, plate or job number') }}" autocomplete="off"><div id="jobPickerResults" class="job-picker-results"></div><p id="jobPickerMessage" class="scan-help" role="status"></p><a href="{{ route('ccs.jobs') }}">{{ __('Need to register a vehicle or repair job?') }}</a></dialog>
<dialog id="codeScannerDialog" class="fast-pos-dialog" aria-labelledby="scannerTitle"><div class="dialog-top"><h2 id="scannerTitle">{{ __('Scan Barcode / QR') }}</h2><button type="button" id="closeCodeScanner">{{ __('Close') }}</button></div><video id="codeScannerVideo" autoplay playsinline muted></video><p id="codeScannerMessage" class="scan-help" role="status"></p><p class="scan-help">{{ __('You can also use a USB/Bluetooth scanner in the search field, or type the printed code.') }}</p></dialog>
<script>
let isCreditConfirming = false;
const form = document.getElementById('posForm');
window.ccsIsWalkin=()=>form.querySelector('[name="ccs_pos_sale_mode"]:checked')?.value==='walkin';
const ccsWalkinEndpoint={{ Illuminate\Support\Js::from(route('ccs.pos.rules.walkin')) }};

// Manage form submission for credit tick logic
const finalizeButton = document.getElementById('saveBtn');
const finalizeLabel = finalizeButton.textContent;
let posSaving = false;

function showPosSubmitError(message) {
    const status = document.getElementById('ccs-pos-submit-status');
    status.textContent = message;
    status.hidden = false;
    status.scrollIntoView({block:'nearest'});
}

let posSaleSaved = false;
window.addEventListener('beforeunload', event => {
    if (posSaleSaved) event.stopImmediatePropagation();
}, true);
for (const event of ['input', 'change', 'ccs-cart-changed']) {
    (event === 'ccs-cart-changed' ? window : form).addEventListener(event, () => { posSaleSaved = false; });
}

async function sendPosSale() {
    if (posSaving) return;
    // R49 discount submit guard: credit confirmation can call send directly.
    window.ccsPosCheckoutTotals();
    const discountPercent=document.getElementById('r48DiscountPercent');
    if(!discountPercent.checkValidity()){
        closeLayer('creditConfirmModal');
        discountPercent.reportValidity();
        isCreditConfirming=false;
        return;
    }
    const creditButton = document.getElementById('confirmCreditBtn');
    const creditLabel = creditButton.textContent;
    const status = document.getElementById('ccs-pos-submit-status');
    const data = new FormData(form);
    const walkin=window.ccsIsWalkin();
    if(walkin){
        data.delete('repair_job_id');
    }else{
        for(const name of ['walkin_customer_name','walkin_customer_phone','walkin_credit_confirmed','walkin_registered_customer_id'])data.delete(name);
    }
    data.delete('ccs_pos_sale_mode');
    if (!data.get('rules_submission')) data.set('rules_submission', data.get('initial_request_token'));
    if (Number(data.get('discount')) > 0) data.set('rules_confirm', '1');
    data.delete('pos_complete_full_payment');
    let navigating = false;
    posSaving = true;
    finalizeButton.disabled = true;
    finalizeButton.textContent = 'Saving…';
    status.hidden = true;
    try {
        const response = await fetch(walkin?ccsWalkinEndpoint:form.action, {
            method:'POST',
            body:data,
            credentials:'same-origin',
            headers:{Accept:'application/json'}
        });
        const target = new URL(response.url || form.action, location.href);
        const invoiceRedirect = response.ok && response.redirected && target.origin === location.origin
            && /\/invoices\/\d+\/?$/.test(target.pathname);
        if (invoiceRedirect) {
            navigating = true;
            posSaleSaved = true;
            location.assign(target.href);
            return;
        }
        if (response.status === 401 || response.status === 419 || /\/login\/?$/.test(target.pathname)) {
            throw new Error('The session expired. Reload and sign in before retrying.');
        }
        const problem = (response.headers.get('Content-Type') || '').includes('application/json')
            ? await response.json() : null;
        const messages = problem?.errors ? Object.values(problem.errors).flat() : [];
        throw new Error(messages.join(' ') || problem?.message || 'Could not open invoice review (HTTP '+response.status+').');
    } catch (error) {
        closeLayer('creditConfirmModal');
        showPosSubmitError(error.message);
    } finally {
        if (!navigating) {
            posSaving = false;
            isCreditConfirming = false;
            finalizeButton.disabled = false;
            finalizeButton.textContent = finalizeLabel;
            creditButton.disabled = false;
            creditButton.textContent = creditLabel;
        }
    }
}

function reviewPosSale(event) {
    event.preventDefault();
    if (posSaving || finalizeButton.disabled) return;
    const job = document.getElementById('jobPick');
    const credit = document.getElementById('isCreditSaleCheckbox');
    document.getElementById('ccs-pos-submit-status').hidden = true;

    if (!window.ccsIsWalkin() && !job.value) {
        showPosSubmitError('Select the registered customer’s exact Ready / Completed Job Card.');
        const picker = document.getElementById('ccs-pos-finalize-feedback');
        if (picker) picker.hidden = false;
        form.dispatchEvent(new Event('ccs-show-jobs'));
        return;
    }
    if (!validate()) {
        showPosSubmitError('Check the cart items and discount before finalizing.');
        return;
    }
    if (Number(document.getElementById('discount').value) > 0
        && !confirm('Review the discount before saving. Confirm these changes?')) return;
    const checkoutTotals=window.ccsPosCheckoutTotals?.();
    const walkin=window.ccsIsWalkin();
    const creditNeeded=credit.checked||(checkoutTotals?.due>0&&(walkin||checkoutTotals?.given>0));
    if (creditNeeded || (walkin&&!window.ccsCounterSelected?.())) {
        const customer=walkin?window.ccsCounterSelected?.():window.ccsR87SelectedJob?.();
        const name=document.getElementById('modalCustName'), phone=document.getElementById('modalWalkinPhone');
        const unknown=walkin&&!customer;
        name.readOnly=!walkin||!!customer;name.required=walkin;
        phone.required=walkin;phone.disabled=!walkin;
        const nic=document.getElementById('modalNic');nic.required=false;
        const nicLabel=nic.previousElementSibling;if(nicLabel?.tagName==='LABEL')nicLabel.textContent=unknown?'NIC / ID Number (optional)':'NIC Number (optional)';
        const addr=document.getElementById('modalAddress'),mail=document.getElementById('modalEmail');
        if(mail.dataset.ccsOriginalRequired===undefined)mail.dataset.ccsOriginalRequired=String(mail.required);
        addr.required=!walkin;mail.required=mail.dataset.ccsOriginalRequired==='true'&&(!walkin||creditNeeded);
        const heading=document.getElementById('creditConfirmModal').querySelector('h2');if(heading)heading.textContent=walkin?(unknown?'Customer Details / Checkout':'Confirm Credit Customer Details'):'Confirm Credit Customer Details';
        const hint=document.getElementById('ccsWalkinCreditHint');hint.textContent=unknown?'Name and phone / WhatsApp are required for every unregistered sale. NIC and address are optional.':'Confirm the saved customer details. NIC and address are optional.';
        const intro=document.getElementById('ccsCheckoutIntro');if(intro)intro.textContent=walkin?'Review customer information for this counter sale.':'Confirm the credit customer details before saving.';
        const nameLabel=name.previousElementSibling;if(nameLabel?.tagName==='LABEL')nameLabel.textContent=walkin?'Customer Name *':'Customer Name';
        const phoneLabel=phone.previousElementSibling;if(phoneLabel?.tagName==='LABEL')phoneLabel.textContent='Phone / WhatsApp Number *';
        const addrLabel=addr.previousElementSibling;if(addrLabel?.tagName==='LABEL')addrLabel.textContent=walkin?'Address (optional)':'Address *';
        document.getElementById('ccsWalkinPhoneRow').hidden=!walkin;
        document.getElementById('ccsWalkinCreditHint').hidden=!walkin;
        name.value=walkin?(customer?.customer_name||document.getElementById('ccsWalkinName').value):(customer?.customer_name||document.getElementById('selectedJobText').textContent.trim());
        phone.value=walkin?(document.getElementById('ccsWalkinPhone').value||customer?.phone||''):'';
        document.getElementById('modalNic').value=walkin?(document.getElementById('finalNic').value||customer?.nic||''):(customer?.nic||'');
        document.getElementById('modalEmail').value=walkin?(document.getElementById('finalEmail').value||customer?.email||''):(customer?.email||'');
        document.getElementById('modalAddress').value=walkin?(document.getElementById('finalAddress').value||customer?.address||''):(customer?.address||'');
        document.getElementById('ccsWalkinConfirmed').value='0';
        openLayer('creditConfirmModal');
        if(walkin)(name.readOnly?phone:name).focus();
        return;
    }
    // A fully paid counter sale does not need a named debt record.
    if(walkin)window.ccsClearWalkinDetails?.();
    sendPosSale();
}
finalizeButton.addEventListener('click', reviewPosSale);
form.addEventListener('submit', reviewPosSale);
// Handling Credit Confirm Details Modal Button
document.getElementById('confirmCreditBtn').addEventListener('click', function() {
    if (posSaving) return;
    const nicVal = document.getElementById('modalNic').value.trim();
    const addressVal = document.getElementById('modalAddress').value.trim();
    const emailField = document.getElementById('modalEmail');
    emailField.value=emailField.value.trim();
    document.getElementById('modalAddress').value=addressVal;
    if(!emailField.reportValidity() || !document.getElementById('modalAddress').reportValidity())return;
    if(nicVal && !/^(?:[0-9]{12}|[0-9]{9}[vVxX])$/.test(nicVal)){alert('Enter a valid NIC or leave it empty.');return;}
    
    if(window.ccsIsWalkin()){
        const name=document.getElementById('modalCustName'),phone=document.getElementById('modalWalkinPhone');
        name.value=name.value.trim();phone.value=phone.value.trim();
        const guest=!window.ccsCounterSelected?.();
        const id=document.getElementById('modalNic');id.value=id.value.trim().toUpperCase();
        if(!name.reportValidity()||!phone.reportValidity()||(guest&&!id.reportValidity()))return;
        if(guest&&id.value&&!/^(?:[0-9]{12}|[0-9]{9}[VX])$/.test(id.value)){alert('Enter a valid NIC / ID number or leave it empty.');id.focus();return;}
        const digits=phone.value.replace(/[\s()-]/g,'');
        if(digits&&!/^(?:0[1-9][0-9]{8}|[1-9][0-9]{8}|94[1-9][0-9]{8}|0094[1-9][0-9]{8}|\+[1-9][0-9]{7,14})$/.test(digits)){alert('Enter a valid phone number.');phone.focus();return;}
        document.getElementById('ccsWalkinName').value=name.value;
        document.getElementById('ccsWalkinPhone').value=phone.value;
        document.getElementById('ccsWalkinConfirmed').value='1';
    }
    // Assign values to hidden inputs
    document.getElementById('finalNic').value = nicVal;
    document.getElementById('finalAddress').value = addressVal;
    document.getElementById('finalEmail').value = emailField.value;
    
    isCreditConfirming = true;
    sendPosSale();
});

function handleFinancialSelect(selectObj) {
    const val = selectObj.value;
    if (!val) return;
    if (val === 'dueBillsModal') {
        openLayer('dueBillsModal');
    } else if (val.startsWith('http')) {
        window.location.href = val;
    }
    selectObj.value = "";
}

function handleProcurementSelect(selectObj) {
    const val = selectObj.value;
    if (!val) return;
    if (val.startsWith('http')) {
        window.location.href = val;
    }
    selectObj.value = "";
}

window.addEventListener('pageshow', function(event) {
    if (event.persisted) window.location.reload();
});

function filterDueList() {
    const input = document.getElementById('dueSearchInput').value.toLowerCase();
    const items = document.querySelectorAll('.due-list-item');
    items.forEach(item => {
        if (item.getAttribute('data-search').includes(input)) item.style.display = 'block';
        else item.style.display = 'none';
    });
}

function selectDueInvoice(element, url, total, due, itemsBase64, paymentsBase64) {
    const escapeHtml=value=>String(value??'').replace(/[&<>"']/g,char=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
    const decodeJson=value=>JSON.parse(new TextDecoder().decode(Uint8Array.from(atob(value),char=>char.charCodeAt(0))));
    document.querySelectorAll('.due-list-item').forEach(el => el.classList.remove('selected'));
    element.classList.add('selected');
    
    document.getElementById('dueDetailsEmpty').style.display = 'none';
    document.getElementById('dueDetailsContent').style.display = 'flex';
    
    document.getElementById('d_total').innerText = 'Rs. ' + total;
    document.getElementById('d_due').innerText = 'Rs. ' + due;
    document.getElementById('d_finalize_btn').href = url;
    const printLink=document.getElementById('d_print_receipt');printLink.href=url+'?print=1';printLink.style.pointerEvents='auto';printLink.style.opacity='1';printLink.setAttribute('aria-disabled','false');
    const printStatus=document.getElementById('r19-pos-print-status');printStatus.textContent='';
    printLink.onclick=async()=>{if(printLink.dataset.sending==='1')return;printLink.dataset.sending='1';printStatus.textContent='Checking invoice email…';try{const endpoint=new URL(url,location.href);if(endpoint.origin!==location.origin)throw Error('Invalid invoice URL');endpoint.pathname=endpoint.pathname.replace(/\/$/,'')+'/print-email';endpoint.search='';endpoint.hash='';const res=await fetch(endpoint,{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':{{ \Illuminate\Support\Js::from(csrf_token()) }}}});const data=await res.json();printStatus.textContent=data.message||'Check invoice email history.';}catch(e){printStatus.textContent='Email status unknown. Review delivery history.';}finally{delete printLink.dataset.sending;}};


    const items = decodeJson(itemsBase64);
    let itemsHtml = '<table style="width:100%; border-collapse: collapse; font-size: 12px; color: #ebf8f3;">';
    itemsHtml += '<tr style="border-bottom: 1px solid #284c4b;"><th style="text-align:left; padding:5px 0;">{{ __('Item') }}</th><th style="text-align:center; padding:5px;">{{ __('Qty') }}</th><th style="text-align:right; padding:5px 0;">{{ __('Amount') }}</th></tr>';
    
    if(items.length === 0) {
        itemsHtml += '<tr><td colspan="3" style="text-align:center; padding: 15px; color:#a9c9c1;">No items found.</td></tr>';
    } else {
        items.forEach(i => {
            itemsHtml += `<tr>
                <td style="padding:8px 0; border-bottom: 1px dashed #1a3c5c;">${escapeHtml(i.description)}</td>
                <td style="text-align:center; padding:8px 5px; border-bottom: 1px dashed #1a3c5c;">${Number(i.quantity)}</td>
                <td style="text-align:right; padding:8px 0; border-bottom: 1px dashed #1a3c5c;">Rs. ${Number(i.line_total_lkr).toLocaleString()}</td>
            </tr>`;
        });
    }
    itemsHtml += '</table>';
    document.getElementById('d_receipt_items').innerHTML = itemsHtml;

    const payments = decodeJson(paymentsBase64);
    let payHtml = '<table style="width:100%; border-collapse: collapse; font-size: 11px; color: #ebf8f3;">';
    
    if(payments.length === 0) {
        payHtml += '<tr><td style="text-align:center; padding: 15px; color:#a9c9c1;">No payments yet.</td></tr>';
    } else {
        payments.forEach(p => {
            payHtml += `<tr>
                <td style="padding:5px 0; border-bottom: 1px dashed #1a3c5c;">${p.date}</td>
                <td style="text-align:right; padding:5px 0; border-bottom: 1px dashed #1a3c5c; color: #b4f6c8;">Rs. ${Number(p.amount).toLocaleString()}</td>
            </tr>`;
        });
    }
    payHtml += '</table>';
    document.getElementById('d_payment_history').innerHTML = payHtml;
}

function unselectDue() {
    document.querySelectorAll('.due-list-item').forEach(el => el.classList.remove('selected'));
    document.getElementById('dueDetailsContent').style.display = 'none';
    document.getElementById('dueDetailsEmpty').style.display = 'block';
}

(()=>{  
'use strict';  
const root=document.getElementById('ccsPos');  
const $=id=>document.getElementById(id);const items=[];
const previousLines={{ Illuminate\Support\Js::from(old('description',[])) }},previousData={{ Illuminate\Support\Js::from(session()->getOldInput()) }};
if(Array.isArray(previousLines))previousLines.slice(0,20).forEach((desc,i)=>items.push({desc:String(desc),qty:Number(previousData.quantity?.[i]||1),price:Number(previousData.unit_price?.[i]||0),serial:previousData.manual_serial?.[i]||previousData.display_serial?.[i]||'',stockPartId:previousData.inventory_item_id?.[i]||null,stockUnitId:previousData.stock_unit_id?.[i]||null,origin:previousData.item_origin?.[i]||'service',requiresSerial:String(previousData.requires_serial?.[i])==='1',isModule:String(previousData.is_battery_module?.[i])==='1',modulePosition:previousData.module_position?.[i]??null,moduleVoltage:previousData.module_voltage?.[i]??null,saleWarrantyRuleId:previousData.expected_warranty_rule_id?.[i]||null,year:previousData.item_year?.[i]||'',condition:previousData.item_condition?.[i]||'',supplier:previousData.item_supplier?.[i]||''}));  
const money=n=>'Rs. '+Number(n).toLocaleString('en-LK',{minimumFractionDigits:2,maximumFractionDigits:2});  
const numeric=v=>{const n=Number(v);return Number.isFinite(n)?n:0};
 const lineCents=it=>Number((BigInt(Math.round(it.qty*100))*BigInt(Math.round(it.price*100))+50n)/100n);  
const el=(tag,txt)=>{const node=document.createElement(tag);node.textContent=txt;return node};  
function alertUser(msg){$('posMessage').textContent=window.ccsText?window.ccsText(msg):msg;$('posMessage').classList.add('show');if($('manualEntry').open)$('entryDesc').focus();else if($('stockQuery'))$('stockQuery').focus();}  
// R49: percentage is the only editable discount field; server still validates money.
let r49DiscountInitialized=false,r49RecoveredAmount=null;
function r49DiscountCents(sub,rate){
 const bp=Math.round(rate*100);
 return Math.floor(sub/10000)*bp+Math.round((sub%10000)*bp/10000);
}
function r49SyncDiscount(sub){
 const amount=$('discount'),percent=$('r48DiscountPercent'),result=$('r49DiscountAmount');
 const currency=n=>'Rs. '+Number(n).toLocaleString('en-LK',{minimumFractionDigits:2,maximumFractionDigits:2});
 if(!r49DiscountInitialized){
  r49DiscountInitialized=true;
  // Older drafts/validation redirects may carry only an absolute discount.
  if(percent.value===''){
   const previous=Number(amount.value),oldCents=Math.round(previous*100);
   percent.value=previous===0?'0':Number.isFinite(previous)&&oldCents>=0&&sub>0&&oldCents<=sub?(oldCents/sub*100).toFixed(2):'';
   if(!Number.isFinite(previous)||oldCents<0||oldCents>sub||r49DiscountCents(sub,Number(percent.value))!==oldCents)r49RecoveredAmount=amount.value;
  }
 }
 percent.setCustomValidity(r49RecoveredAmount===null?'':'Review the restored discount and enter its percentage before saving.');
 const rate=Number(percent.value),valid=percent.validity.valid&&Number.isFinite(rate)&&rate>=0&&rate<=100;
 if(valid)amount.value=(r49DiscountCents(sub,rate)/100).toFixed(2);
 else amount.value=r49RecoveredAmount===null?'0.00':r49RecoveredAmount;
 result.dataset.invalid=String(!valid);
 result.textContent=r49RecoveredAmount!==null?'Restored discount: '+currency(Number(r49RecoveredAmount))+' — re-enter percentage to confirm.':valid?'Discount amount: '+currency(Number(amount.value)):'Enter a valid discount percentage from 0 to 100 (up to 2 decimal places).';
}
function r49ResetDiscount(){r49DiscountInitialized=true;r49RecoveredAmount=null;$('discount').value='0';$('r48DiscountPercent').value='0';$('r48DiscountPercent').setCustomValidity('');}
function totals(){
 const cents=v=>Math.max(0,Math.round(numeric(v)*100));
 const sub=items.reduce((sum,it)=>sum+lineCents(it),0);
 r49SyncDiscount(sub);
 const disc=cents($('discount').value),net=Math.max(0,sub-disc);
  const taxRate=Number($('ccsPosTaxRate').value);
  const tax=Number((BigInt(net)*BigInt(taxRate)+5000n)/10000n);
  const total=net+tax,tender=cents($('givenMoney').value),cash=$('initialMethod').value==='cash';
  if($('ccsPosTaxAmount'))$('ccsPosTaxAmount').textContent=money(tax/100);
 const applied=Math.min(total,tender),due=total-applied,change=cash?Math.max(0,tender-total):0;
 const invalid=(tender>0&&total===0)||(!cash&&tender>total)||!$('givenMoney').validity.valid&&$('givenMoney').validity.customError===false;
 $('subtotalText').textContent=money(sub/100);$('grandText').textContent=money(total/100);
 $('r22Given').textContent=money(tender/100);$('r22Applied').textContent=money(applied/100);$('changeText').textContent=money(change/100);$('r22Due').textContent=money(due/100);
 $('changeRow').classList.toggle('positive',change>0);$('r22DueRow').classList.toggle('negative',due>0);
 $('discount').setCustomValidity(disc>sub?'Discount cannot exceed subtotal':'');
 $('givenMoney').setCustomValidity(tender>0&&total===0?'No payment is needed for a zero-total invoice.':!cash&&tender>total?'Non-cash payment cannot exceed the invoice total.':'');
 $('r22PaymentNote').textContent=invalid?'Check payment amount and method.':due>0?'Unpaid amount will remain outstanding in Credit & Sales after finalization.':'Payment is recorded only after finalizing.';
 return {subtotal:sub/100,discount:disc/100,tax:tax/100,grand:total/100,given:tender/100,applied:applied/100,due:due/100,change:change/100};
}
window.ccsPosCheckoutTotals = totals;
function adjustQuantity(index,delta){
 const item=items[index];if(!item||item.serial||item.saleWarrantyRuleId)return;
 const qty=Math.round((item.qty+delta)*100)/100;if(qty<=0||qty>10000)return;
 if(item.stockPartId){const other=items.filter((it,i)=>i!==index&&String(it.stockPartId)===String(item.stockPartId)).reduce((sum,it)=>sum+it.qty,0);if(other+qty>Number(item.maxAvailable??10000))return alertUser('Not enough available stock.');}
 item.qty=qty;render();
}
form.addEventListener('ccs-pos-reset-paid-cart', () => {
    items.length = 0;$('givenMoney').value='0';r49ResetDiscount();
    for (const id of ['finalNic', 'finalAddress', 'finalEmail']) $(id).value = '';
    render();
});
function render(){
 const area=$('itemRows'),hidden=$('postLines');area.replaceChildren();hidden.replaceChildren();
 $('saveBtn').disabled=items.length===0;$('previewBtn').disabled=items.length===0;
 $('cartCount').textContent=items.length+' '+(window.ccsText?window.ccsText('items'):'items');
 if(!items.length){const empty=el('div',window.ccsText?window.ccsText('Select parts above, or add a service.'):'Select parts above, or add a service.');empty.className='pos-cart-empty';area.append(empty);}
 items.forEach((it,i)=>{
  const row=el('article','');row.className='pos-cart-item';const top=el('div','');top.className='pos-cart-item-top';const description=el('div','');description.append(el('strong',it.desc));if(it.serial)description.append(el('small','SN: '+it.serial));if(it.isModule&&it.moduleVoltage!==null&&it.moduleVoltage!==undefined&&it.moduleVoltage!=='')description.append(el('small','Position '+it.modulePosition+' · '+it.moduleVoltage+' V'));if(it.saleWarrantyName)description.append(el('small',it.saleWarrantyName));
  if(it.year||it.condition||it.supplier){const more=el('details','');more.append(el('summary',window.ccsText?window.ccsText('Part details'):'Part details'),el('small',[it.year,it.condition,it.supplier].filter(Boolean).join(' · ')));description.append(more);}
  const remove=el('button','×');remove.type='button';remove.className='pos-remove';remove.setAttribute('aria-label','Remove '+it.desc);remove.onclick=()=>{items.splice(i,1);render();};top.append(description,remove);
  const bottom=el('div','');bottom.className='pos-cart-item-bottom';const stepper=el('div','');stepper.className='qty-stepper';
  const minus=el('button','−'),plus=el('button','+');minus.type=plus.type='button';minus.setAttribute('aria-label','Reduce quantity of '+it.desc);plus.setAttribute('aria-label','Increase quantity of '+it.desc);minus.disabled=Boolean(it.serial||it.saleWarrantyRuleId||it.qty<=1);plus.disabled=Boolean(it.serial||it.saleWarrantyRuleId);minus.onclick=()=>adjustQuantity(i,-1);plus.onclick=()=>adjustQuantity(i,1);stepper.append(minus,el('span',String(it.qty)),plus);
  const amount=el('strong',money(lineCents(it)/100));bottom.append(stepper,amount);row.append(top,el('small',money(it.price)+' × '+it.qty),bottom);area.append(row);
  [['description[]',it.desc],['quantity[]',it.qty],['unit_price[]',it.price],['item_year[]',it.year||''],['item_condition[]',it.condition||''],['item_supplier[]',it.supplier||''],['expected_warranty_rule_id[]',it.saleWarrantyRuleId||''],['inventory_item_id[]',it.stockPartId||''],['stock_unit_id[]',it.stockUnitId||''],['manual_serial[]',it.stockPartId&&it.stockUnitId?'':(it.serial||'')],['display_serial[]',it.serial||''],['module_voltage[]',it.moduleVoltage??''],['module_position[]',it.modulePosition??''],['requires_serial[]',it.requiresSerial?'1':'0'],['is_battery_module[]',it.isModule?'1':'0'],['item_origin[]',it.stockPartId?'manual_part':(it.origin||'service')]].forEach(([name,value])=>{const input=document.createElement('input');input.type='hidden';input.name=name;input.value=value;hidden.append(input);});
 });totals();window.dispatchEvent(new Event('ccs-cart-changed'));
}
function add(){const desc=$('entryDesc').value.trim(),qty=numeric($('entryQty').value),price=numeric($('entryPrice').value);$('posMessage').classList.remove('show');if(!desc||desc.length>200)return alertUser('Enter a service or part name.');if(!Number.isFinite(qty)||qty<=0||qty>10000)return alertUser('Enter a valid quantity.');if(!Number.isFinite(price)||price<0||price>99999999)return alertUser('Enter a valid unit price.');if(items.length>=20)return alertUser('Maximum 20 items per invoice.');const origin=$('entryType').value,serial=origin==='service'?'':$('entrySerial').value.trim();if(serial&&qty!==1)return alertUser('Add each serialized part with quantity 1.');if(serial&&items.some(it=>it.serial&&it.serial.toUpperCase()===serial.toUpperCase()))return alertUser('That serial is already on this invoice.');items.push({desc,qty,price,origin,serial,requiresSerial:origin!=='service'&&($('entryRequiresSerial').checked||$('entryIsModule').checked),isModule:origin!=='service'&&$('entryIsModule').checked,modulePosition:origin!=='service'&&$('entryIsModule').checked&&$('entryModulePosition').value!==''?Number($('entryModulePosition').value):null,moduleVoltage:origin!=='service'&&$('entryIsModule').checked&&$('entryModuleVoltage').value!==''?Number($('entryModuleVoltage').value):null,year:$('entryYear').value.trim(),condition:$('entryCondition').value.trim(),supplier:$('entrySupplier').value.trim()});$('entryYear').value='';$('entryCondition').value='';$('entrySupplier').value='';$('entryDesc').value='';$('entryQty').value='1';$('entryPrice').value='0';$('entrySerial').value='';render();$('entryDesc').focus();window.dispatchEvent(new Event('ccs-r42-part-added'));}  
window.validate = function(){if(window.ccsCounterNeedsSelection?.()){alertUser('Select a search result or clear the search to continue without registration.');return false}if(!window.ccsIsWalkin()&&!$('jobPick').value){form.dispatchEvent(new Event('ccs-show-jobs'));$('openJobPicker').focus();$('openJobPicker').click();return false}if(!items.length){alertUser('Add at least one item before saving.');return false}if(window.ccsIsWalkin()&&items.some(it=>(!it.stockPartId&&it.origin!=='manual_part')||it.isModule)){alertUser('Vehicle service and battery module installation require Registered / Job. Other serialized and warranty parts can be sold in Walk-in.');return false}const {subtotal,discount}=totals();if(!$('r48DiscountPercent').checkValidity()){$('r48DiscountPercent').reportValidity();return false}if(discount>subtotal||!$('discount').checkValidity()){$('discount').reportValidity();return false}if(!$('givenMoney').checkValidity()){$('givenMoney').reportValidity();return false}return true}  
window.openLayer = function(id){$(id).classList.add('open');$(id).querySelector('[data-close]')?.focus()}
window.closeLayer = function(id){$(id).classList.remove('open')}  
function preview(){if(!validate())return;const data=totals(),area=$('previewBody');area.replaceChildren();const heading=el('p','CCS SOLUTIONS · Draft Preview (not saved)');heading.className='pos-subtext';area.append(heading);const choice=$('jobPick');area.append(el('p',window.ccsIsWalkin()?'Parts Sale: '+(window.ccsCounterSelected?.()?.customer_name||'Walk-in customer'):'Job: '+$('selectedJobText').textContent));
const warrantyChoice=$('warranty_rule_id');
if(warrantyChoice && warrantyChoice.value) { area.append(el('p', 'Attached Warranty: ' + warrantyChoice.options[warrantyChoice.selectedIndex].text)); }
const table=document.createElement('table'),head=document.createElement('thead'),hr=document.createElement('tr');['Service / Part','Qty','Unit','Amount'].forEach(t=>hr.append(el('th',t)));head.append(hr);table.append(head);const tb=document.createElement('tbody');items.forEach(it=>{const tr=document.createElement('tr');[it.desc+(it.serial?' · SN: '+it.serial:''),String(it.qty),money(it.price),money(lineCents(it)/100)].forEach(t=>tr.append(el('td',t)));tb.append(tr)});table.append(tb);area.append(table);area.append(el('p','Subtotal: '+money(data.subtotal)));area.append(el('p','Discount: '+money(data.discount)));if(data.tax>0)area.append(el('p','Tax: '+money(data.tax)));const total=el('h2','TOTAL: '+money(data.grand));area.append(total);area.append(el('p','Given money: '+money(data.given)+' (review before confirming)'));area.append(el('p','Payment to apply: '+money(data.applied)),el('p','Change to customer: '+money(data.change)),el('p','Outstanding after payment: '+money(data.due)));area.append(el('p','Save the draft, then confirm payment in Payment Finalization before printing.'));openLayer('previewLayer')}  
$('openManualEntry').addEventListener('click',()=>{$('manualEntry').open=!$('manualEntry').open;if($('manualEntry').open){$('manualEntry').scrollIntoView({block:'nearest'});$('entryDesc').focus();}});
$('addItem').addEventListener('click',add);$('entryDesc').addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();add()}});$('entryPrice').addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();add()}});$('r48DiscountPercent').addEventListener('input',()=>{r49RecoveredAmount=null;totals();});$('givenMoney').addEventListener('input',totals);$('initialMethod').addEventListener('change',totals);$('previewBtn').addEventListener('click',preview);$('clearItems').addEventListener('click',()=>{if(items.length&&!confirm((window.ccsText?.('Clear this sale and the selected customer?') ?? 'Clear this sale and the selected customer?')))return;items.length=0;$('givenMoney').value='0';r49ResetDiscount();form.dispatchEvent(new Event('ccs-reset-job'));form.dispatchEvent(new Event('ccs-sale-cleared'));render()});root.querySelectorAll('[data-close]').forEach(b=>b.addEventListener('click',()=>closeLayer(b.dataset.close)));root.querySelectorAll('.pos-layer').forEach(layer=>layer.addEventListener('click',e=>{if(e.target===layer)closeLayer(layer.id)}));document.addEventListener('keydown',e=>{if(e.key==='Escape')root.querySelectorAll('.pos-layer.open').forEach(layer=>closeLayer(layer.id))});$('previewSave').addEventListener('click',()=>{
    closeLayer('previewLayer');
    finalizeButton.click();
});

const stockSearch=$('stockSearch');
if(stockSearch){
 const catalogUrl={{ Illuminate\Support\Js::from(route('ccs.stock.catalog')) }};
 let catalog=[],searchVersion=0,stockFilter='all',stockInputTimer;
 const stockDialog=$('stockSelectDialog');
 let readingVersion=0;
 async function loadModuleReading(){
  const version=++readingVersion,part=catalog.find(p=>String(p.id)===$('stockPart').value),module=Boolean(Number(part?.is_battery_module));
  $('stockModuleFields').hidden=!module;$('stockModulePosition').value='';$('stockModuleVoltage').value='';
  if(!module)return;
  $('stockModuleHint').textContent=window.ccsText('Enter readings here if they are not saved in the Job Card.');
  const unit=part.units.find(u=>String(u.id)===$('stockUnit').value),job=$('jobPick').value;
  if(!unit||!job)return;
  try{const response=await fetch({{ Illuminate\Support\Js::from(route('ccs.stock.module-reading')) }}+'?'+new URLSearchParams({job_id:job,serial:unit.serial_number}),{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});if(!response.ok)return;const body=await response.json();if(version!==readingVersion)return;if(body.reading){$('stockModulePosition').value=body.reading.position;$('stockModuleVoltage').value=body.reading.voltage??'';$('stockModuleHint').textContent=window.ccsText('Saved Job Card reading loaded. Check it before adding.');}}catch(error){if(version===readingVersion)$('stockModuleHint').textContent=window.ccsText('Unable to load saved readings. Enter the measured values here.');}
 }
 $('stockModulePosition').addEventListener('input',()=>++readingVersion);$('stockModuleVoltage').addEventListener('input',()=>++readingVersion);$('stockUnit').addEventListener('change',loadModuleReading);$('jobPick').addEventListener('change',()=>{if(stockDialog.open)loadModuleReading();});

 const stockMessage=message=>{const translated=window.ccsText?window.ccsText(message):message;$('stockPickerMessage').textContent=translated;if(stockDialog.open){$('stockSelectMessage').textContent=translated;$('stockSelectMessage').classList.add('show');}};
 $('closeStockSelect').addEventListener('click',()=>stockDialog.close());stockDialog.addEventListener('close',()=>{++searchVersion;clearTimeout(stockInputTimer);});stockDialog.addEventListener('keydown',event=>{if(event.key==='Enter'&&!event.shiftKey&&event.target.tagName!=='BUTTON'){event.preventDefault();$('addStockPart').click();}});
 function renderCatalog(){
  const area=$('stockCards');area.replaceChildren();const visible=catalog.filter(part=>stockFilter==='all'||(stockFilter==='serial'?needsSerial(part):!needsSerial(part)));
  $('catalogCount').textContent=visible.length+' '+(window.ccsText?window.ccsText('shown'):'shown');
  for(const part of visible){const card=el('button','');card.type='button';card.className='pos-item-card';card.dataset.category=part.category||'';card.setAttribute('aria-label',(Number(part.has_serial)?'Select serial for ':'Add ')+part.name);const icon=el('span',Number(part.has_serial)?'▣':'▦');icon.className='r3-product-icon';const plus=el('span','+');plus.className='r3-product-plus';const code=el('span',part.sku+' · '+Math.max(0,Number(part.quantity_on_hand)-items.filter(it=>String(it.stockPartId)===String(part.id)).reduce((n,it)=>n+it.qty,0))+' '+(window.ccsText?window.ccsText('available'):'available'));code.className='pos-item-meta';const top=el('div','');top.className='pos-item-top';top.append(el('b',part.name),plus);card.append(top,code);if(part.item_year||part.condition){const meta=el('span',[part.item_year,part.condition].filter(Boolean).join(' · '));meta.className='pos-item-meta';card.append(meta);}const price=el('div','');price.className='pos-item-foot';price.append(el('strong',money(part.selling_price_lkr)),el('span',window.ccsText('Add')));card.append(price);if(part.warranty_package){const warranty=el('span',part.warranty_package);warranty.className='pos-item-meta';card.append(warranty);}card.addEventListener('click',()=>{$('stockPart').value=String(part.id);showPart();stockDialog.showModal();focusUnit();});area.append(card);}
  if(!visible.length){const empty=el('p',window.ccsText?window.ccsText('No available parts match this filter. Search another code or name.'):'No available parts match this filter. Search another code or name.');empty.className='pos-hint';area.append(empty);}
 }
 document.querySelectorAll('[data-stock-filter]').forEach(button=>button.addEventListener('click',()=>{stockFilter=button.dataset.stockFilter;document.querySelectorAll('[data-stock-filter]').forEach(tab=>tab.classList.toggle('active',tab===button));renderCatalog();}));

 /* v100 sealed serial flow */ function serialAtSale(part){return part?.serial_entry_mode==='manual'||[true,1,'1','true'].includes(part?.serial_on_sale);}
 function needsSerial(part){return serialAtSale(part)||[true,1,'1','true'].includes(part?.has_serial);}
 function availableUnits(part){return part.units.filter(u=>!items.some(it=>String(it.stockUnitId)===String(u.id)||it.serial&&it.serial.toUpperCase()===u.serial_number.toUpperCase()));}

 const selectedUnits=new Set();
 const unitList=el('div','');unitList.id='v95UnitList';unitList.className='v95-unit-list';unitList.setAttribute('role','listbox');unitList.setAttribute('aria-label','Select Unit Number');$('stockUnit').after(unitList);$('stockUnit').hidden=true;
 const unitHint=el('p','');unitHint.className='pos-hint';unitList.after(unitHint);
 function wanted(){return Number($('stockQuantity').value);}
 function renderUnits(){const part=catalog.find(p=>String(p.id)===$('stockPart').value);unitList.replaceChildren();if(!part)return;const available=availableUnits(part);for(const id of selectedUnits)if(!available.some(u=>String(u.id)===id))selectedUnits.delete(id);unitList.setAttribute('aria-multiselectable',String(wanted()>1));for(const u of available){const b=el('button',u.serial_number);b.type='button';b.setAttribute('role','option');b.dataset.unitId=String(u.id);b.setAttribute('aria-selected',String(selectedUnits.has(String(u.id))));b.addEventListener('click',()=>{const id=String(u.id);if(wanted()===1){selectedUnits.clear();selectedUnits.add(id);}else if(selectedUnits.has(id))selectedUnits.delete(id);else if(selectedUnits.size<wanted())selectedUnits.add(id);else return stockMessage('Select exactly one different serial for each unit.');syncUnits();});b.addEventListener('keydown',e=>{const buttons=[...unitList.children],i=buttons.indexOf(b);if(['ArrowDown','ArrowUp','Home','End'].includes(e.key)){e.preventDefault();const j=e.key==='Home'?0:e.key==='End'?buttons.length-1:Math.max(0,Math.min(buttons.length-1,i+(e.key==='ArrowDown'?1:-1)));buttons[j].focus();if(wanted()===1)buttons[j].click();}if(e.key===' '){e.preventDefault();b.click();}if(e.key==='Enter'){e.preventDefault();e.stopPropagation();if(!selectedUnits.has(String(u.id)))b.click();$('addStockPart').click();}});unitList.append(b);}if(!unitList.children.length)unitList.append(el('p','No units available. Remove a unit from the cart to select it again.'));syncUnits();}
 function syncUnits(){for(const b of unitList.querySelectorAll('button'))b.setAttribute('aria-selected',String(selectedUnits.has(b.dataset.unitId)));$('stockUnit').value=[...selectedUnits][0]||'';unitHint.hidden=$('stockSerialRow').hidden;unitHint.textContent=selectedUnits.size+' / '+(wanted()||1)+' units selected. Use arrows to move; Space to select; Enter to add.';$('stockUnit').dispatchEvent(new Event('change'));}
 $('stockQuantity').addEventListener('input',()=>{while(selectedUnits.size>Math.max(0,wanted()))selectedUnits.delete([...selectedUnits].pop());renderUnits();});
 function focusUnit(){if(!$('stockSealedRow').hidden){$('stockSealedSerial').focus();return;}if($('stockSerialRow').hidden){$('stockQuantity').focus();return;}const first=unitList.querySelector('[aria-selected="true"]')||unitList.querySelector('button');if(first){if(wanted()===1)first.click();first.focus();}else $('stockQuantity').focus();}
 window.addEventListener('ccs-cart-changed',()=>{if(catalog.length){const part=catalog.find(p=>String(p.id)===$('stockPart').value);if(part){$('stockUnit').replaceChildren(el('option',''));for(const u of availableUnits(part)){const o=el('option',u.serial_number);o.value=u.id;$('stockUnit').append(o);}renderUnits();}renderCatalog();}});
 function syncSerialEntry(){const part=catalog.find(p=>String(p.id)===$('stockPart').value),sealed=serialAtSale(part),saved=sealed&&$('stockSerialMethod').value==='saved';$('stockSealedRow').hidden=!sealed||saved;
$('stockSealedSerial').required=sealed&&!saved;$('stockSealedSerial').disabled=!sealed||saved;
$('stockSealedRow').style.setProperty('display',sealed&&!saved?'block':'none','important');
$('stockSerialRow').hidden=!part||!needsSerial(part)||(sealed&&!saved);if(sealed&&!saved)$('stockUnit').value='';if(saved)$('stockSealedSerial').value='';}
 $('stockSerialMethod').addEventListener('change',()=>{syncSerialEntry();renderUnits();focusUnit();loadModuleReading();});
 function showPart(){selectedUnits.clear();$('stockSelectMessage').textContent='';$('stockSelectMessage').classList.remove('show');const part=catalog.find(p=>String(p.id)===$('stockPart').value);const serialized=part&&needsSerial(part);$('stockSerialMethod').value='new';$('stockSerialMethodRow').hidden=!(part&&serialAtSale(part)&&part.units.length);$('stockSealedSerial').value='';$('stockQuantity').disabled=false;$('stockQuantity').value='1';$('stockUnit').replaceChildren();$('stockSelectName').textContent=part?part.name:'Select Part';$('stockWarranty').textContent=part?(part.warranty_package?'Warranty: '+part.warranty_package+' · Card created on finalization.':'No warranty package assigned — no automatic warranty card will be issued.') : '';if(part){$('stockPrice').textContent=money(part.selling_price_lkr);if(serialized){const placeholder=el('option',window.ccsText('Select Unit Number'));placeholder.value='';$('stockUnit').append(placeholder);}for(const unit of availableUnits(part)){const option=el('option',unit.serial_number);option.value=unit.id;$('stockUnit').append(option);}const scanned=$('stockQuery').value.trim().toUpperCase();const match=part.units.find(unit=>unit.serial_number.toUpperCase()===scanned);if(match){$('stockUnit').value=String(match.id);selectedUnits.add(String(match.id));$('stockSerialMethod').value='saved';}if(Boolean(Number(part.is_battery_module)))$('stockWarranty').textContent+=' Module readings can be entered here and saved with the invoice.';}else $('stockPrice').textContent='—';syncSerialEntry();renderUnits();loadModuleReading();}
  /* R42: background GET only. No form, cart, price, selected job or serial edits. */
  let r42RefreshRunning=false,r42RefreshTimer,r42InputEpoch=0;
  document.addEventListener('input',e=>{if(e.isTrusted)r42InputEpoch++;},true);
  document.addEventListener('compositionstart',()=>r42InputEpoch++,true);
  window.ccsR42RefreshCatalog=async function(){
   const field=$('stockQuery'),partSelect=$('stockPart'),area=$('stockCards');
   const blocked=()=>stockDialog.open||root.querySelector('.pos-layer.open')||area.contains(document.activeElement)||stockSearch.disabled||document.hidden;
   if(r42RefreshRunning||blocked()||navigator.onLine===false)return false;
   const raw=field.value,normalized=window.ccsParsePartCode?window.ccsParsePartCode(raw):raw.trim(),version=searchVersion;
   let touched=false;const touch=()=>{touched=true;};
   document.addEventListener('input',touch,true);document.addEventListener('compositionstart',touch,true);area.addEventListener('pointerdown',touch,true);stockDialog.addEventListener('focusin',touch,true);
   r42RefreshRunning=true;
   const abort=new AbortController(),timeout=setTimeout(()=>abort.abort(),10000);
   try{
    const response=await fetch(catalogUrl+'?'+new URLSearchParams({q:normalized}),{credentials:'same-origin',cache:'no-store',redirect:'error',signal:abort.signal,headers:{Accept:'application/json','X-CCS-R42-Background':'1'}});
    if(!response.ok)throw Error('Stock refresh unavailable');
    const body=await response.json();
    if(touched||blocked()||version!==searchVersion||field.value!==raw||!Array.isArray(body.data))return false;
    const next=body.data;if(!next.every(p=>p&&p.id!=null&&Array.isArray(p.units)))return false;
    const scanned=raw.trim().toUpperCase();const rank=p=>p.units.some(u=>String(u.serial_number||'').toUpperCase()===scanned)?3:(String(p.barcode||'').toUpperCase()===scanned?2:(String(p.sku||'').toUpperCase()===scanned?1:0));
    next.sort((a,b)=>rank(b)-rank(a));
    const selected=partSelect.value,options=document.createDocumentFragment();
    for(const part of next){const option=el('option',part.name+' · '+part.sku+' · '+part.quantity_on_hand+' available');option.value=part.id;options.append(option);}
    catalog=next;partSelect.replaceChildren(options);if(next.some(p=>String(p.id)===selected))partSelect.value=selected;
    $('stockMissingLink').hidden=catalog.length>0;
    // Refresh availability ceilings only, never the sale's selected price or quantity.
    for(const it of items){if(!it.stockPartId)continue;const p=next.find(p=>String(p.id)===String(it.stockPartId));if(p&&Number.isFinite(Number(p.quantity_on_hand)))it.maxAvailable=Number(p.quantity_on_hand);}
    renderCatalog();return true;
   }finally{clearTimeout(timeout);r42RefreshRunning=false;document.removeEventListener('input',touch,true);document.removeEventListener('compositionstart',touch,true);area.removeEventListener('pointerdown',touch,true);stockDialog.removeEventListener('focusin',touch,true);}
  };
  window.addEventListener('ccs-r42-part-added',()=>{
   clearTimeout(r42RefreshTimer);
   const before=r42InputEpoch;
   r42RefreshTimer=setTimeout(()=>{if(before===r42InputEpoch)window.ccsR42RefreshCatalog().catch(()=>{});},180);
  });
 async function searchStock(open=false){clearTimeout(stockInputTimer);if(!open&&stockDialog.open)return;const version=++searchVersion;stockSearch.disabled=true;stockMessage('Searching stock…');try{const normalized=window.ccsParsePartCode?window.ccsParsePartCode($('stockQuery').value):$('stockQuery').value.trim();$('stockQuery').value=normalized;const response=await fetch(catalogUrl+'?'+new URLSearchParams({q:normalized}),{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});if(!response.ok)throw Error('Unable to load stock.');const body=await response.json();if(version!==searchVersion)return;catalog=body.data;$('stockMissingLink').hidden=catalog.length>0;const scanned=$('stockQuery').value.trim().toUpperCase();const rank=p=>p.units.some(u=>u.serial_number.toUpperCase()===scanned)?3:(String(p.barcode||'').toUpperCase()===scanned?2:(p.sku.toUpperCase()===scanned?1:0));catalog.sort((a,b)=>rank(b)-rank(a));$('stockPart').replaceChildren();for(const part of catalog){const option=el('option',part.name+' · '+part.sku+' · '+part.quantity_on_hand+' available');option.value=part.id;$('stockPart').append(option);}showPart();renderCatalog();const serialMatch=catalog.find(p=>p.units.some(unit=>unit.serial_number.toUpperCase()===scanned));const exact=catalog.filter(p=>[p.sku,p.barcode].some(v=>v&&String(v).toUpperCase()===scanned));const chosen=serialMatch||(exact.length===1?exact[0]:(catalog.length===1?catalog[0]:null));if(chosen&&open){window.ccsHideTouchKeyboard?.();$('stockPart').value=String(chosen.id);showPart();if(!stockDialog.open)stockDialog.showModal();focusUnit();}stockMessage(body.enabled?(catalog.length?'Select a card to add. Search to find more parts (up to 25 matches shown).':'No available matching stock.'):'Stock trial is disabled. Use manual entry.');if(stockDialog.open){$('stockSelectMessage').textContent='';$('stockSelectMessage').classList.remove('show');}}catch(error){if(version===searchVersion)stockMessage(error.message);}finally{if(version===searchVersion)stockSearch.disabled=false;}}
 stockSearch.addEventListener('click',()=>searchStock(true));window.ccsFindStockCode=code=>{$('stockQuery').value=code;searchStock(true);};$('stockQuery').addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();event.stopPropagation();searchStock(true);}});$('stockPart').addEventListener('change',showPart);$('stockQuery').addEventListener('input',()=>{clearTimeout(stockInputTimer);stockInputTimer=setTimeout(()=>searchStock(false),300);});

 $('addStockPart').addEventListener('click',()=>{
  const part=catalog.find(p=>String(p.id)===$('stockPart').value);if(!part)return stockMessage('Search and choose an available part.');
  const qty=wanted(),serialized=needsSerial(part),sealed=serialAtSale(part)&&$('stockSerialMethod').value!=='saved',module=Boolean(Number(part.is_battery_module)),position=$('stockModulePosition').value,voltage=$('stockModuleVoltage').value;
  if(!Number.isInteger(qty)||qty<1||qty>10000)return stockMessage('Enter a whole quantity from 1 to 10000.');
  if(module&&(qty!==1||!Number.isInteger(Number(position))||Number(position)<1||Number(position)>100||voltage===''||!Number.isFinite(Number(voltage))||Number(voltage)<0||Number(voltage)>99999.999))return stockMessage('Add modules one at a time with a unique position and measured voltage.');
  if(module&&items.some(it=>it.isModule&&Number(it.modulePosition)===Number(position)))return stockMessage('Two modules cannot use the same position.');
  let units=[];
  if(serialized&&sealed){const numbers=$('stockSealedSerial').value.split(/\r?\n/).map(s=>s.trim()).filter(Boolean);if(numbers.length!==qty||numbers.some(s=>s.length>100))return stockMessage('Enter one actual serial per unit, one per line. Serial count must match Quantity.');if(new Set(numbers.map(s=>s.toUpperCase())).size!==qty)return stockMessage('Every unit must have a different serial.');if(numbers.some(s=>part.units.some(u=>u.serial_number.toUpperCase()===s.toUpperCase())))return stockMessage('That serial is already registered. Select the saved unit instead.');units=numbers.map(serial=>({serial}));}
  else if(serialized){units=availableUnits(part).filter(u=>selectedUnits.has(String(u.id))).map(u=>({id:u.id,serial:u.serial_number}));if(units.length!==qty)return stockMessage('Select exactly '+qty+' different unit serials. Use Space or tap to select.');}
  else units=part.default_warranty_rule_id?Array.from({length:qty},()=>({serial:''})):[{serial:'',qty}];
  if(units.some(u=>u.serial&&items.some(it=>it.serial&&it.serial.toUpperCase()===u.serial.toUpperCase())))return stockMessage('That serial is already on this invoice.');
  const inCart=items.filter(it=>String(it.stockPartId)===String(part.id)).reduce((n,it)=>n+it.qty,0);if(inCart+qty>Number(part.quantity_on_hand))return stockMessage('Not enough available stock.');
  if(sealed&&qty>Number(part.quantity_on_hand)-part.units.length-items.filter(it=>String(it.stockPartId)===String(part.id)&&!it.stockUnitId).reduce((n,it)=>n+it.qty,0))return stockMessage('Not enough unopened packs. Select saved units separately.');
  if(items.length+units.length>20)return stockMessage('Maximum 20 invoice items.');
  for(const u of units)items.push({desc:part.name,qty:u.qty||1,price:Number(part.selling_price_lkr),year:part.item_year||'',condition:part.condition||'',supplier:part.supplier||'',saleWarrantyName:part.warranty_package||'',saleWarrantyRuleId:part.default_warranty_rule_id||null,maxAvailable:Number(part.quantity_on_hand),modulePosition:module?Number(position):null,moduleVoltage:module?Number(voltage):null,requiresSerial:serialized,isModule:module,stockPartId:part.id,stockUnitId:u.id||null,serial:u.serial});
  render();if(stockDialog.open)stockDialog.close();stockMessage('Part added to current sale.');$('stockQuery').focus({preventScroll:true});window.dispatchEvent(new Event('ccs-r42-part-added'));
 });

 searchStock();
}
render();  
})();  
</script>  
<script>
(()=>{
 const $=id=>document.getElementById(id),jobDialog=$('jobPickerDialog'),scanDialog=$('codeScannerDialog');
 const searchUrl={{ Illuminate\Support\Js::from(route('ccs.pos.jobs.search')) }};
 const text=value=>window.ccsText?window.ccsText(value):value;
 let jobVersion=0,jobTimer,stream=null,scanVersion=0,scanTimer,scanTarget='stock',confirmedJobId=$('jobPick').value,confirmedJob=null;
 const element=(tag,value)=>{const node=document.createElement(tag);node.textContent=value;return node;};
 function eligible(job){return ['ready','completed'].includes(job.status);}
 function jobLabel(job){return [job.registration_number,job.customer_name,job.phone,job.job_number].filter(Boolean).join(' · ');}
 function billingLabel(job){return job.status==='completed'?'Completed — Not billed':job.status==='ready'?'Ready — Not billed':String(job.status||'').replaceAll('_',' ')+' — Not billed';}
 function clearCredit(){for(const id of ['finalNic','finalAddress','finalEmail','modalNic','modalAddress','modalEmail'])if($(id))$(id).value='';if($('isCreditSaleCheckbox'))$('isCreditSaleCheckbox').checked=false;if(typeof isCreditConfirming!=='undefined')isCreditConfirming=false;}
 let queueJobs={{ Illuminate\Support\Js::from($jobs) }},queueFilter='ready',lastJobs=[];
 confirmedJob=queueJobs.find(j=>String(j.id)===confirmedJobId)||null;
 window.ccsR87SelectedJob=()=>confirmedJob&&String(confirmedJob.id)===$('jobPick').value?confirmedJob:null;
 function hideJobs(){ $('inlineJobDropdown').hidden=true;$('openJobPicker').setAttribute('aria-expanded','false'); }
 function showSelection(job=confirmedJob){
  const id=$('jobPick').value,option=$('jobPick').selectedOptions[0],box=$('v71SelectedCustomer');
  $('selectedJobText').textContent=id&&option?option.textContent:text('No customer / vehicle selected');
  if(id&&option)$('openJobPicker').value=option.textContent;
  box.replaceChildren();box.hidden=!id;
  if(id&&job){box.append(element('strong',job.registration_number+' · '+job.customer_name),element('small',[job.phone,job.customer_code].filter(Boolean).join(' · ')),element('small',[job.make,job.model,job.job_number].filter(Boolean).join(' · ')),element('small',billingLabel(job)));}
 }
 function chooseJob(job){
  if(window.ccsIsWalkin())return;
  if(!eligible(job)){ $('inlineJobMessage').textContent=text('Save the repair status as Ready or Completed before billing this job.');return;}
  const changed=confirmedJobId!==String(job.id);
  if(confirmedJobId&&changed&&$('postLines').querySelector('input')&&!confirm(text('Use the current invoice items for this different customer / vehicle / job?'))){restoreSelection();return;}
  ++jobVersion;clearTimeout(jobTimer);
  let option=[...$('jobPick').options].find(option=>option.value===String(job.id));
  if(!option){option=element('option','');option.value=job.id;$('jobPick').append(option);}
  option.disabled=false;option.textContent=jobLabel(job);$('jobPick').value=String(job.id);
  if(changed)clearCredit();
  confirmedJobId=String(job.id);confirmedJob=job;$('restoreJobSelection').hidden=true;showSelection();renderQueue();$('jobPick').dispatchEvent(new Event('change'));hideJobs();if(jobDialog.open)jobDialog.close();if($('stockQuery'))$('stockQuery').focus();
 }
 function resetSelection(){
  ++jobVersion;clearTimeout(jobTimer);confirmedJobId='';confirmedJob=null;lastJobs=[];$('openJobPicker').value='';$('jobPick').value='';$('restoreJobSelection').hidden=true;showSelection();hideJobs();if(jobDialog.open)jobDialog.close();renderQueue();$('jobPick').dispatchEvent(new Event('change'));
 }
 $('posForm').addEventListener('ccs-reset-job',resetSelection);
 function restoreSelection(){++jobVersion;clearTimeout(jobTimer);$('jobPick').value=confirmedJobId;$('restoreJobSelection').hidden=true;showSelection();hideJobs();$('jobPick').dispatchEvent(new Event('change'));}
 $('restoreJobSelection').addEventListener('click',restoreSelection);
 function makeJobRow(job){
  const ready=eligible(job),row=element('div','');row.className='r23-job-row';
  const button=element('button','');button.type='button';button.className='r23-job-option';button.disabled=!ready;
  const head=element('span','');head.className='r23-job-heading';head.append(element('strong',job.registration_number||'—'),element('span',job.customer_name||'—'));
  const detail=element('span',[job.phone,job.customer_code,job.make,job.model].filter(Boolean).join(' · '));detail.className='r23-job-meta';
  const bottom=element('span','');bottom.className='r23-job-bottom';bottom.append(element('span',job.job_number));const status=element('span',billingLabel(job));status.className='r23-billing-status'+(ready?' ready':'');bottom.append(status);
  button.append(head,detail,bottom);if(ready)button.addEventListener('click',()=>chooseJob(job));row.append(button);
  if(!ready){const link=element('a',text('Update repair status')+' →');link.href={{ Illuminate\Support\Js::from(route('ccs.jobs')) }}+'?'+new URLSearchParams({job_id:job.id});row.append(link);}
  return row;
 }
 function renderJobs(jobs,target){target.replaceChildren();if(jobs.length){const heading=element('h3',text('Registered customers · unbilled Job Cards'));heading.className='r23-results-title';target.append(heading);}for(const job of jobs)target.append(makeJobRow(job));}
 function renderQueue(){const area=$('v70JobQueue');if(!area)return;area.replaceChildren();const shown=queueJobs.filter(j=>queueFilter==='ready'?eligible(j):!eligible(j));for(const job of shown)area.append(makeJobRow(job));if(!shown.length)area.append(element('p',text('No unbilled jobs in this status.')));}
 async function refreshQueue(){
  const b=$('v70RefreshQueue');b.disabled=true;
  try{const r=await fetch(searchUrl+'?'+new URLSearchParams({q:''}),{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});if(!r.ok)throw Error();const body=await r.json();queueJobs=Array.isArray(body.data)?body.data:[];
   // Verify a selected job by its own unique job number rather than a truncated queue page.
   if(confirmedJobId&&confirmedJob){const selectedId=confirmedJobId;const check=await fetch(searchUrl+'?'+new URLSearchParams({q:confirmedJob.job_number}),{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});if(!check.ok)throw Error();const result=await check.json();if(confirmedJobId===selectedId&&!(result.data||[]).some(j=>String(j.id)===selectedId&&eligible(j))){resetSelection();$('inlineJobMessage').textContent=text('Selected Job Card is no longer available for billing.');$('inlineJobDropdown').hidden=false;}}
   renderQueue();
  }catch(e){$('inlineJobMessage').textContent=text('Unable to load jobs.');$('inlineJobDropdown').hidden=false;}finally{b.disabled=false;}
 }
 $('v70RefreshQueue')?.addEventListener('click',refreshQueue);
 document.querySelectorAll('[data-queue-filter]').forEach(b=>b.addEventListener('click',()=>{queueFilter=b.dataset.queueFilter;document.querySelectorAll('[data-queue-filter]').forEach(x=>x.classList.toggle('active',x===b));renderQueue();}));renderQueue();
 async function searchJobs(submit=false){
  const version=++jobVersion,q=$('openJobPicker').value.trim();
  $('inlineJobDropdown').hidden=false;$('openJobPicker').setAttribute('aria-expanded','true');$('inlineJobMessage').textContent=text('Searching…');$('inlineJobResults').replaceChildren();
  try{
   const response=await fetch(searchUrl+'?'+new URLSearchParams({q}),{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});
   if(!response.ok)throw Error('Unable to load jobs.');const body=await response.json();if(version!==jobVersion)return;
   lastJobs=Array.isArray(body.data)?body.data:[];renderJobs(lastJobs,$('inlineJobResults'));
   $('inlineJobMessage').textContent=lastJobs.length?text('Select the correct number plate and Job Card.'):text('No matching unbilled jobs. Create a Job Card for a registered customer / vehicle first.');
   if(submit&&lastJobs.length===1&&eligible(lastJobs[0]))chooseJob(lastJobs[0]);
  }catch(error){if(version===jobVersion)$('inlineJobMessage').textContent=error.message;}
 }
 $('openJobPicker').addEventListener('focus',()=>{if(!$('jobPick').value)searchJobs();});
 $('openJobPicker').addEventListener('click',()=>{if($('inlineJobDropdown').hidden&&!$('jobPick').value)searchJobs();});
 $('openJobPicker').addEventListener('input',()=>{++jobVersion;clearTimeout(jobTimer);$('jobPick').value='';$('v71SelectedCustomer').hidden=true;$('selectedJobText').textContent=text('Select the correct customer, vehicle and Job Card.');$('restoreJobSelection').hidden=!confirmedJobId;$('inlineJobResults').replaceChildren();$('inlineJobDropdown').hidden=false;$('openJobPicker').setAttribute('aria-expanded','true');$('inlineJobMessage').textContent=text('Searching…');$('jobPick').dispatchEvent(new Event('change'));jobTimer=setTimeout(()=>searchJobs(),180);});
 $('openJobPicker').addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();clearTimeout(jobTimer);if(!$('jobPick').value)searchJobs(true);}if(event.key==='Escape'){++jobVersion;clearTimeout(jobTimer);hideJobs();}if(event.key==='ArrowDown'){event.preventDefault();$('inlineJobResults').querySelector('button:not(:disabled)')?.focus();}});
 $('inlineJobResults').addEventListener('keydown',event=>{const buttons=[...$('inlineJobResults').querySelectorAll('button:not(:disabled)')];const i=buttons.indexOf(document.activeElement);if(event.key==='ArrowDown'||event.key==='ArrowUp'){event.preventDefault();const next=i+(event.key==='ArrowDown'?1:-1);if(next>=0&&next<buttons.length)buttons[next].focus();else $('openJobPicker').focus();}if(event.key==='Escape'){hideJobs();$('openJobPicker').focus();}});
 document.addEventListener('click',event=>{if(!event.target.closest('.pos-job-row')){++jobVersion;clearTimeout(jobTimer);hideJobs();}});
 $('closeJobPicker').addEventListener('click',()=>jobDialog.close());
 $('jobPickerSearch').addEventListener('input',()=>{const q=$('jobPickerSearch').value.trim().toLocaleLowerCase();renderJobs(lastJobs.filter(j=>[j.customer_name,j.customer_code,j.phone,j.registration_number,j.job_number,j.make,j.model].join(' ').toLocaleLowerCase().includes(q)),$('jobPickerResults'));});
 $('jobPickerSearch').addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();$('jobPickerResults').querySelector('button:not(:disabled)')?.focus();}});showSelection();
 function syncManual(){const isService=$('entryType').value==='service';$('partRequirementOptions').hidden=isService;$('manualSerialRow').hidden=isService;$('manualMetadata').hidden=isService;if(isService){$('entrySerial').value='';$('entryYear').value='';$('entryCondition').value='';$('entrySupplier').value='';}}
 $('entryType').addEventListener('change',syncManual);syncManual();
 window.ccsParsePartCode=raw=>{
  const value=String(raw||'').trim();if(!value)return '';
  let code=value;
  if(value.startsWith('{')){let parsed;try{parsed=JSON.parse(value);}catch(error){throw Error('This QR is not a valid product code.');}code=parsed.serial_number||parsed.serial||parsed.barcode||parsed.sku||parsed.code;if(typeof code!=='string')throw Error('QR needs a serial, barcode or product code.');}
  else if(/^https?:\/\//i.test(value)){const url=new URL(value);code=['serial_number','serial','barcode','sku','code'].map(key=>url.searchParams.get(key)).find(Boolean);if(!code)throw Error('This QR is a website link, not a registered part code. Enter the actual serial or product code.');}
  code=code.trim();if(code.length>150)throw Error('Scanned code is too long.');return code;
 };
 function stopScanner(){scanVersion++;clearTimeout(scanTimer);if(stream){stream.getTracks().forEach(track=>track.stop());stream=null;}$('codeScannerVideo').srcObject=null;}
 async function startScanner(target){
  if(window.ccsScannerMode && window.ccsScannerMode!=='camera'){const input=target==='stock'?$('stockQuery'):$('entrySerial');input.focus();if(target==='stock')$('stockPickerMessage').textContent=text('Scan with your USB/Bluetooth reader or type the code, then press Enter.');else $('posMessage').textContent=text('Scan with your USB/Bluetooth reader or type the code, then press Enter.');return;}
  stopScanner();scanTarget=target;scanDialog.showModal();const version=scanVersion;
  const status=$('codeScannerMessage');status.textContent=text('Starting camera…');
  if(!('BarcodeDetector' in window)||!navigator.mediaDevices?.getUserMedia){status.textContent=text('Camera scanning is not available here. Use a USB/Bluetooth scanner or type the code.');return;}
  try{
   const supported=await BarcodeDetector.getSupportedFormats();const formats=['qr_code','code_128','code_39','ean_13','ean_8','upc_a','upc_e','itf','data_matrix'].filter(format=>supported.includes(format));if(!formats.length)throw Error('No supported camera barcode formats.');
   if(version!==scanVersion||!scanDialog.open)return;const detector=new BarcodeDetector({formats});const preferredCamera=window.ccsR45?.read().camera;let camera;try{camera=await navigator.mediaDevices.getUserMedia({video:preferredCamera?{deviceId:{exact:preferredCamera}}:{facingMode:{ideal:'environment'}},audio:false});}catch(error){if(!preferredCamera||!['NotFoundError','OverconstrainedError'].includes(error.name))throw error;if(version!==scanVersion||!scanDialog.open)return;camera=await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'}},audio:false});}
   if(version!==scanVersion||!scanDialog.open){camera.getTracks().forEach(track=>track.stop());return;}stream=camera;const video=$('codeScannerVideo');video.srcObject=stream;await video.play();status.textContent=text('Point the camera at the barcode or QR label.');
   async function detect(){if(version!==scanVersion||!scanDialog.open)return;try{const values=await detector.detect(video);if(version!==scanVersion)return;if(values.length){const code=window.ccsParsePartCode(values[0].rawValue);if(scanTarget==='manual'){if(code.length>100)throw Error('Serial number is too long.');$('entrySerial').value=code;}else if(window.ccsFindStockCode)window.ccsFindStockCode(code);scanDialog.close();return;}}catch(error){status.textContent=error.message;}if(version===scanVersion)scanTimer=setTimeout(detect,250);}
   detect();
  }catch(error){if(version===scanVersion){if(stream)stream.getTracks().forEach(track=>track.stop());stream=null;status.textContent=text('Camera could not start. Use a USB/Bluetooth scanner or type the code.');}}
 }
 $('entrySerial').addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();try{const serial=window.ccsParsePartCode($('entrySerial').value);if(serial.length>100)throw Error('Serial number is too long.');$('entrySerial').value=serial;$('entryDesc').focus();}catch(error){$('posMessage').textContent=error.message;$('posMessage').classList.add('show');}}});
 $('scanStock')?.addEventListener('click',()=>startScanner('stock'));$('scanManual').addEventListener('click',()=>startScanner('manual'));$('closeCodeScanner').addEventListener('click',()=>scanDialog.close());scanDialog.addEventListener('close',stopScanner);window.addEventListener('pagehide',stopScanner);document.addEventListener('visibilitychange',()=>{if(document.hidden&&scanDialog.open)scanDialog.close();});
})();
</script>

<script>
if({{ Illuminate\Support\Js::from(request()->query('panel')==='payments') }})window.openLayer('dueBillsModal');
</script>

<style>.v95-unit-list{display:grid;gap:6px;max-height:32dvh;overflow:auto}.v95-unit-list button{text-align:left;padding:12px;background:var(--t-alt,#19313e)!important;color:var(--t-ink,#eee)!important}.v95-unit-list button[aria-selected="true"]{background:var(--t-button,#ffd129)!important;color:var(--t-button-ink,#111)!important}.v95-unit-list [aria-selected="true"]{outline:2px solid var(--t-button,#ffd129)}.v95-unit-list button:focus-visible{outline:3px solid #45a5ff}</style>

<script>
(()=>{
 const f=document.getElementById('posForm'), job=document.getElementById('jobPick');
 f.addEventListener('ccs-show-jobs',()=>{if(!window.ccsIsWalkin())document.getElementById('openJobPicker').focus();});
 document.getElementById('ccs-finalize-choose-job').addEventListener('click',()=>{document.getElementById('ccs-pos-finalize-feedback').hidden=true;f.dispatchEvent(new Event('ccs-show-jobs'));});
 job.addEventListener('change',()=>{document.getElementById('ccs-pos-finalize-feedback').hidden=true;});
})();
</script>
<style>
.r22-pos-breakdown{display:grid;gap:5px;border-top:1px solid var(--t-border,#444);border-bottom:1px solid var(--t-border,#444);padding:10px 0;margin:10px 0}.r22-pos-breakdown .pos-money{margin:0}.r22-pos-breakdown .pos-money strong{font-variant-numeric:tabular-nums}.r22-pos-breakdown .negative strong{color:#f87171}.r22-pos-breakdown .positive strong{color:#22c55e}

.r23-job-dropdown{max-height:350px;overflow:auto;border:1px solid var(--t-border,#414147);padding:8px;border-radius:10px;margin-top:6px;background:transparent;scrollbar-width:thin}
.r23-job-dropdown[hidden]{display:none!important}.r23-results-title{font-size:.76rem;margin:4px 6px 8px;opacity:.78;font-weight:700}.r23-job-row{display:grid;gap:4px;margin:0 0 7px;min-width:0}.r23-job-row>a{font-size:.78rem;padding:0 8px 4px}.r23-job-option{width:100%;min-width:0;display:grid!important;gap:6px;padding:11px 12px!important;text-align:left;white-space:normal;line-height:1.35;color:inherit!important;background:transparent!important;border:1px solid var(--t-border,#414147)!important;border-radius:9px;box-shadow:none!important;cursor:pointer}.r23-job-option:not(:disabled):hover,.r23-job-option:focus-visible{border-color:#f97316!important;outline:2px solid #f97316;outline-offset:-2px;background:rgba(249,115,22,.06)!important}.r23-job-option:disabled{opacity:.72;cursor:not-allowed}.r23-job-heading,.r23-job-bottom{display:flex;align-items:center;justify-content:space-between;gap:6px 14px;flex-wrap:wrap}.r23-job-heading strong{font-size:1rem;font-weight:800;color:#f97316}.r23-job-heading>span{font-weight:650}.r23-job-meta,.r23-job-bottom{font-size:.77rem;font-weight:500;overflow-wrap:anywhere}.r23-job-meta{opacity:.85}.r23-billing-status{font-size:.72rem;padding:3px 7px;border:1px solid currentColor;border-radius:5px;color:#b88722}.r23-billing-status.ready{color:#16835a}.r23-job-option:disabled .r23-billing-status{color:inherit}.r23-job-bottom span:first-child{opacity:.85}.r23-job-dropdown #inlineJobMessage{font-size:.8rem;margin:7px 4px}.r23-job-dropdown #inlineJobMessage:empty{display:none}
</style>
<style id="ccs-walkin-r1-style">
#ccsPos .ccs-sale-modes{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin:0 0 14px}
#ccsPos .ccs-sale-modes label{display:flex!important;align-items:center;justify-content:center;gap:9px;margin:0;min-height:44px;padding:10px;border:1px solid var(--t-border,var(--line,#414147));border-radius:10px;cursor:pointer;text-align:center;line-height:1.35;font-weight:700;background:var(--t-alt,var(--panel,#18181b));color:inherit}
#ccsPos .ccs-sale-modes label:has(input:checked){background:var(--v2-accent,#f97316)!important;color:#fff!important;border-color:var(--v2-accent,#f97316)}
#ccsPos .ccs-sale-modes input{width:16px!important;min-width:16px!important;height:16px!important;min-height:0!important;padding:0!important;margin:0!important;accent-color:#2563eb}
#ccsPos :is(#ccsWalkinInfo,#r3Registered,#v71SelectedCustomer,.r3-ready-jobs,#ccsWalkinPhoneRow,#ccsWalkinCreditHint)[hidden]{display:none!important}
#ccsPos #modalCustName:not([readonly]){color:inherit;background:var(--t-alt,var(--panel,#18181b));border:1px solid var(--v2-accent,#f97316)}
#ccsPos #ccsWalkinInfo{padding:9px 12px;border-radius:9px;border:1px solid var(--t-border,var(--line,#414147));margin:0 0 10px}
@media(max-width:420px){#ccsPos .ccs-sale-modes{gap:6px}#ccsPos .ccs-sale-modes label{font-size:.85rem;padding:9px 5px;gap:5px}}
</style>
<script id="ccs-walkin-r1-mode">
(()=>{
 const $=id=>document.getElementById(id), form=$('posForm');
 const radios=[...form.querySelectorAll('[name="ccs_pos_sale_mode"]')];
 let previous='registered';
 window.ccsClearWalkinDetails=()=>{
  for(const id of ['ccsWalkinName','ccsWalkinPhone','finalNic','finalAddress','finalEmail','modalCustName','modalWalkinPhone','modalNic','modalAddress','modalEmail'])if($(id))$(id).value='';
  $('ccsWalkinConfirmed').value='0';isCreditConfirming=false;
 };
 function paint(){
  const walkin=window.ccsIsWalkin();
  $('r3Registered').hidden=walkin;
  $('ccsWalkinInfo').hidden=!walkin;
  form.querySelector('.r3-ready-jobs').hidden=walkin;
  if(walkin)$('v71SelectedCustomer').hidden=true;
  $('ccs-pos-finalize-feedback').hidden=true;
 }
 for(const radio of radios)radio.addEventListener('change',()=>{
  const next=radios.find(r=>r.checked)?.value||'registered';
  if(next===previous)return;
  if(posSaving||($('postLines').querySelector('input')&&!confirm('Change sale type and keep the current cart items?'))){radios.forEach(r=>r.checked=r.value===previous);return;}
  previous=next;
  form.dispatchEvent(new Event('ccs-reset-job'));
  window.ccsClearWalkinDetails();
  $('isCreditSaleCheckbox').checked=false;
  closeLayer('creditConfirmModal');
  $('ccs-pos-submit-status').hidden=true;
  paint();
 });
 for(const event of ['ccs-sale-cleared','ccs-pos-reset-paid-cart'])form.addEventListener(event,()=>{window.ccsClearWalkinDetails();$('isCreditSaleCheckbox').checked=false;paint();});
 paint();
})();
</script>
<style id="ccs-counter-r2-style">
#ccsPos #ccsCounterResults[hidden],#ccsPos #ccsCounterChosen[hidden],#ccsPos #ccsCounterRemove[hidden]{display:none!important}
#ccsPos .ccs-counter-options{display:grid;gap:8px;margin-top:12px}
#ccsPos #ccsCounterResults{display:grid;gap:5px;max-height:240px;overflow:auto}
#ccsPos #ccsCounterResults button{display:grid!important;gap:4px;width:100%;text-align:left;white-space:normal;padding:10px;border:1px solid var(--t-border,#555);border-radius:8px;background:var(--t-alt,#18181b);color:inherit}
#ccsPos #ccsCounterChosen{border:1px solid #27966c;border-radius:8px;padding:10px;overflow-wrap:anywhere}
</style>
<script id="ccs-counter-r2-ui">
(()=>{
 const $=id=>document.getElementById(id), form=$('posForm'), search=$('ccsCounterSearch'), results=$('ccsCounterResults'), chosen=$('ccsCounterChosen'), remove=$('ccsCounterRemove'), status=$('ccsCounterStatus'), field=$('ccsCounterCustomerId');
 const endpoint={{ Illuminate\Support\Js::from(route('ccs.pos.jobs.search')) }};
 let selected=null,timer,version=0,controller,previous=window.ccsIsWalkin();
 window.ccsCounterSelected=()=>selected&&String(selected.id)===field.value?selected:null;
 window.ccsCounterNeedsSelection=()=>window.ccsIsWalkin()&&search.value.trim()!==''&&!window.ccsCounterSelected();
 function stop(){++version;clearTimeout(timer);controller?.abort();results.replaceChildren();results.hidden=true;}
 function clear(resetText=true){stop();selected=null;field.value='';if(resetText)search.value='';chosen.hidden=true;remove.hidden=true;status.textContent='';window.ccsClearWalkinDetails?.();}
 function choose(c){if(posSaving||!window.ccsIsWalkin())return;clear();selected=c;field.value=String(c.id);search.value=[c.customer_name,c.customer_code,c.phone].filter(Boolean).join(' · ');chosen.textContent='Selected registered customer: '+search.value;chosen.hidden=false;remove.hidden=false;status.textContent='No Job Card or vehicle required for eligible parts.';}
 async function lookup(q){
  if(!window.ccsIsWalkin()||q.length<2)return;
  const v=++version;controller?.abort();controller=new AbortController();status.textContent='Searching customers…';
  try{
   const url=new URL(endpoint,location.href);url.searchParams.set('counter','1');url.searchParams.set('q',q);
   const response=await fetch(url,{credentials:'same-origin',headers:{Accept:'application/json'},signal:controller.signal});
   if(!response.ok||!(response.headers.get('content-type')||'').includes('application/json'))throw Error('Customer search unavailable.');
   const data=await response.json();if(v!==version||!window.ccsIsWalkin())return;
   results.replaceChildren();for(const c of data.customers||[]){const b=document.createElement('button');b.type='button';const title=document.createElement('strong');title.textContent=c.customer_name;const sub=document.createElement('small');sub.textContent=[c.customer_code,c.phone].filter(Boolean).join(' · ');b.append(title,sub);b.addEventListener('click',()=>choose(c));results.append(b);}
   results.hidden=!results.childElementCount;status.textContent=results.hidden?'No registered customers found. Clear the search to continue without registration.':'Select the correct customer.';
  }catch(e){if(e.name!=='AbortError'&&v===version){results.hidden=true;status.textContent='Could not search customers. Try again.';}}
 }
 search.addEventListener('input',()=>{if(posSaving)return;clear(false);const q=search.value.trim();if(q.length<2){status.textContent=q?'Enter at least two characters.':'';return;}timer=setTimeout(()=>lookup(q),180);});
 search.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();if(!selected){clearTimeout(timer);lookup(search.value.trim());}}if(e.key==='Escape')stop();});
 remove.addEventListener('click',()=>{if(!posSaving){clear();search.focus();}});
 for(const radio of form.querySelectorAll('[name="ccs_pos_sale_mode"]'))radio.addEventListener('change',()=>{const next=window.ccsIsWalkin();if(next!==previous){clear();previous=next;}});
 for(const event of ['ccs-sale-cleared','ccs-pos-reset-paid-cart'])form.addEventListener(event,()=>clear());
})();
</script>

<style id="ccs-counter-r3-style">
#ccsPos #ccsGuestSkip[hidden]{display:none!important}
#ccsPos #creditConfirmModal .pos-dialog{max-height:90dvh;overflow-y:auto}
</style>
@endsection
