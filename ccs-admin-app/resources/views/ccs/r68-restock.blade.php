@extends('ccs.layout')
@section('title', __('Restock'))
@section('body-class','ccs-directory-page')
@section('content')
@include('ccs.partials.r68-stock-style')
@php
    $serialized = (bool)$part->has_serial && !(bool)($part->serial_on_sale ?? false);
    $sealed = (bool)($part->serial_on_sale ?? false);
@endphp
<div class="r68-page">
    <div class="heading"><div><div class="eyebrow">{{ __('WORKSHOP / STOCK') }}</div><h1>{{ __('Restock') }}</h1><p>{{ __('Receive more units against the existing item code.') }}</p></div><div class="actions"><a class="btn secondary" href="{{ route('ccs.stock',['q'=>$part->sku]) }}">{{ __('Back to stocks') }}</a><a class="btn secondary" href="{{ route('ccs.stock.movements') }}">{{ __('Daily Stock Movements') }}</a></div></div>
    <section class="card r68-receive">
        <div class="r68-receive-head"><div><h2>{{ $part->name }}</h2><p class="muted">{{ __('Item Code') }}: {{ $part->sku }} · {{ __('Barcode') }}: {{ $part->barcode ?: '—' }}</p></div><span class="r68-status {{ !$part->active?'inactive':((int)$part->quantity_on_hand<=0?'out':((int)$part->quantity_on_hand<=(int)$part->reorder_level?'low':'in')) }}">{{ !$part->active?__('Inactive'):((int)$part->quantity_on_hand<=0?__('Out of Stock'):((int)$part->quantity_on_hand<=(int)$part->reorder_level?__('Low stock'):__('In stock'))) }}</span></div>
        <div class="r68-kpis r68-kpis-three"><div><small>{{ __('Available now') }}</small><strong>{{ number_format((int)$part->quantity_on_hand) }}</strong></div><div><small>{{ __('Minimum level') }}</small><strong>{{ number_format((int)$part->reorder_level) }}</strong></div><div><small>{{ __('Recorded unit cost') }}</small><strong>{{ $part->purchase_price_lkr===null?'—':'LKR '.number_format((float)$part->purchase_price_lkr,2) }}</strong></div></div>
        @if(!$part->active)
          <p class="r68-warning">{{ __('This item is inactive. Receiving stock does not enable it in POS.') }}</p>
        @endif
        @if(session('success'))<p class="r68-success" role="status">{{ session('success') }}</p>@endif
        @if($errors->any())<div class="r68-warning" role="alert"><strong>{{ __('Please correct:') }}</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('ccs.stock.receive',$part->id) }}" data-ccs-native-submit id="r68ReceiveForm" data-current-qty="{{ (int)$part->quantity_on_hand }}" data-serialized="{{ $serialized?'1':'0' }}">
            @csrf
            <input type="hidden" name="rules_version" value="{{ $version }}">
            <input type="hidden" name="rules_submission" value="{{ (string)\Illuminate\Support\Str::uuid() }}">
            @if($serialized)
                <label for="r68Serials">{{ __('Actual serial numbers (one per line)') }}</label>
                <textarea id="r68Serials" name="serials" rows="6" required maxlength="21000" autocomplete="off" data-input-english placeholder="SN001&#10;SN002">{{ old('serials') }}</textarea>
                <p class="muted">{{ __('Quantity is calculated from the actual serials. Existing serials cannot be reused. Maximum 200 per receive.') }}</p>
            @else
                <label for="r68Qty">{{ __('Received quantity') }}</label>
                <input id="r68Qty" name="quantity" type="number" inputmode="numeric" min="1" max="10000" step="1" value="{{ old('quantity') }}" required placeholder="0">
                <p class="muted">{{ $sealed?__('Sealed packs: enter quantity now and capture the actual serial in POS.'):__('Enter the number of additional units physically received.') }}</p>
            @endif
            <div class="r68-preview-qty"><span>{{ __('Expected available quantity after receive') }}</span><strong id="r68Expected">{{ number_format((int)$part->quantity_on_hand) }}</strong></div>
            <label class="r68-confirm"><input type="checkbox" name="rules_confirm" value="1" required> {{ __('I confirm that these additional units have been received and checked.') }}</label>
            <div class="actions"><a class="btn secondary" href="{{ route('ccs.stock',['q'=>$part->sku]) }}">{{ __('Cancel') }}</a><button class="btn primary" type="submit">{{ __('Receive Stock') }}</button></div>
        </form>
        <p class="muted">{{ __('A stock movement is recorded with the current staff account and server time. Existing item code, prices and serial history remain unchanged.') }}</p>
    </section>
</div>
@verbatim
<script id="ccs-r68-receive-js">
(()=>{const f=document.getElementById('r68ReceiveForm'),out=document.getElementById('r68Expected');if(!f||!out)return;const serial=f.querySelector('[name=serials]'),qty=f.querySelector('[name=quantity]');function paint(){const count=serial?serial.value.split(/\r?\n/).map(x=>x.trim()).filter(Boolean).length:Number(qty?.value||0);out.textContent=Number.isInteger(count)&&count>=0?(Number(f.dataset.currentQty)+count).toLocaleString('en-LK'):'—';}f.addEventListener('input',paint);paint();})();
</script>
@endverbatim
@endsection
