@extends('ccs.layout')
@section('title', __('Stocks'))
@section('body-class', 'ccs-directory-page')
@section('content')
{{-- CCS_R68_STOCK --}}
@include('ccs.partials.r68-stock-style')
{{-- CCS_R70_STOCK_SIDE --}}
@include('ccs.partials.r70-stock-side')
<div class="r68-page r70-inventory">
@php
    $allStockForChart = \Illuminate\Support\Facades\DB::table('inventory_items')
        ->where('active', true)
        ->orderBy('name')
        ->limit(20)
        ->get(['id', 'sku', 'name', 'category', 'quantity_on_hand', 'reorder_level', 'purchase_price_lkr', 'selling_price_lkr']);
    $maxQty = max(10, (int)$allStockForChart->max('quantity_on_hand'));
    $firstPart = $parts->first();
@endphp

<div class="heading">
  <div>
    <div class="eyebrow">WORKSHOP</div>
    <h1>{{ __('Stocks') }}</h1>
    <p>{{ __('Track spare parts, Item Codes, quantities, and reorder levels.') }}</p>
  </div>
  <div class="actions">
    <a class="btn secondary" href="{{ route('ccs.stock.movements') }}">{{ __('Daily Stock Movements') }}</a>
    <a class="btn secondary" href="{{ route('ccs.pos') }}">{{ __('POS Sale') }}</a>
    <button type="button" class="btn primary" data-r3-open="newStock">+ {{ __('New stock item') }}</button>
  </div>
</div>

<section class="card r7-stock-state"><div><strong>{{ __('POS stock integration') }}: {{ $enabled ? __('Enabled') : __('Disabled') }}</strong><p class="muted">{{ __('Only active stock with available quantity is shown in POS. New items with zero quantity appear here but not in POS.') }}</p></div>@if(app(\App\Services\CcsAdministration::class)->can(auth()->user(),'ccs.stock.trial','POST'))<form method="POST" action="{{ route('ccs.stock.trial') }}">@csrf<input type="hidden" name="enabled" value="{{ $enabled ? 0 : 1 }}"><button class="btn {{ $enabled ? 'secondary' : 'primary' }}" type="submit">{{ $enabled ? __('Disable POS stock') : __('Enable POS stock') }}</button></form>@endif</section>
<div class="grid kpis" style="margin-bottom:18px">
  <div class="card kpi"><div class="kpi-top">{{ __('Stock items') }}</div><strong>{{ $metrics->total ?? 0 }}</strong><small>{{ __('Product catalog') }}</small></div>
  <div class="card kpi"><div class="kpi-top">{{ __('Units in stock') }}</div><strong>{{ $metrics->remaining ?? 0 }}</strong><small>{{ __('Available units') }}</small></div>
  <div class="card kpi"><div class="kpi-top">{{ __('Stock value') }}</div><strong>LKR {{ number_format($metrics->value ?? 0, 2) }}</strong><small>{{ __('At recorded cost') }}</small></div>
  <div class="card kpi"><div class="kpi-top">{{ __('Low stock') }}</div><strong>{{ (int)($metrics->low ?? 0) + (int)($metrics->empty ?? 0) }}</strong><small>{{ __('Reorder required') }}</small></div>
</div>

<div class="stock-split">
  <div class="stock-left">
    <section class="card r70-stock-table-card" style="padding:16px">
      <form method="GET" action="{{ route('ccs.stock') }}" class="filters" style="margin-bottom:14px">
        <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('Search by name, Item Code, barcode or serial...') }}">
        <select name="stock_status">
          <option value="">{{ __('All statuses') }}</option>
          <option value="in" @selected(request('stock_status')==='in')>{{ __('In Stock') }}</option>
          <option value="low" @selected(request('stock_status')==='low')>{{ __('Low Stock') }}</option>
          <option value="out" @selected(request('stock_status')==='out')>{{ __('Out of Stock') }}</option>
        </select>
        <button type="submit" class="btn">{{ __('Search') }}</button>
      </form>
      <div class="r68-table-wrap">
        <table class="r68-table r68-inventory-table" data-ccs-grid-skip>
          <thead>
            <tr>
              <th>{{ __('Item Name') }}</th>
              <th>{{ __('Item Code') }}</th><th>{{ __('Barcode') }}</th><th>{{ __('Condition') }}</th>
              <th>{{ __('Category') }}</th>
              <th>{{ __('Available Qty') }}</th>
              <th>{{ __('Min Level') }}</th>
              <th>{{ __('Unit Price') }} (LKR)</th>
              <th>{{ __('Selling Price') }} (LKR)</th>
              <th>{{ __('Status') }}</th>
              <th>{{ __('Restock') }}</th>
            </tr>
          </thead>
          <tbody>
          @forelse($parts as $part)
            @php
              $rem = (int)$part->quantity_on_hand;
              $min = (int)$part->reorder_level;
              $stLabel = !$part->active ? 'Inactive' : ($rem === 0 ? 'Out of Stock' : ($rem <= $min ? 'Low stock' : 'In stock'));
              $stCls = !$part->active ? 'inactive' : ($rem <= 0 ? 'out' : ($rem <= $min ? 'low' : 'in'));
              $val = $part->purchase_price_lkr === null ? 0 : $rem * (float)$part->purchase_price_lkr;
            @endphp
            <tr class="row-clickable {{ $loop->first ? 'row-selected' : '' }}"
                onclick="selectV2StockRow(this)"
                data-name="{{ $part->name }}"
                data-code="{{ $part->sku }}" data-barcode="{{ $part->barcode ?: '—' }}" data-condition="{{ $part->condition ?: '—' }}"
                data-category="{{ $part->category ?: '—' }}"
                data-qty="{{ $rem }}"
                data-min="{{ $min }}"
                data-cost="LKR {{ number_format((float)($part->purchase_price_lkr ?? 0), 2) }}"
                data-price="LKR {{ number_format((float)($part->selling_price_lkr ?? 0), 2) }}"
                data-value="LKR {{ number_format($val, 2) }}"
                data-status="{{ __($stLabel) }}">
              <td data-label="{{ __('Item Name') }}"><b>{{ $part->name }}</b></td>
              <td data-label="{{ __('Item Code') }}"><span class="code-tag">{{ $part->sku }}</span></td><td data-label="{{ __('Barcode') }}">{{ $part->barcode ?: '—' }}</td><td data-label="{{ __('Condition') }}">{{ $part->condition ?: '—' }}</td>
              <td data-label="{{ __('Category') }}">{{ $part->category ?: '—' }}</td>
              <td data-label="{{ __('Available Qty') }}" class="r68-number"><b>{{ $rem }}</b></td>
              <td data-label="{{ __('Min Level') }}" class="r68-number">{{ $min }}</td>
              <td data-label="{{ __('Unit Price') }} (LKR)" class="r68-number">{{ $part->purchase_price_lkr===null?'—':number_format((float)$part->purchase_price_lkr,2) }}</td>
              <td data-label="{{ __('Selling Price') }} (LKR)" class="r68-number">{{ number_format((float)($part->selling_price_lkr ?? 0),2) }}</td>
              <td data-label="{{ __('Status') }}"><span class="r68-status {{ $stCls }}">{{ __($stLabel) }}</span></td>
              <td data-label="{{ __('Restock') }}">@if(app(\App\Services\CcsAdministration::class)->can(auth()->user(),'ccs.stock.receive','POST'))<a class="r68-restock-btn" href="{{ route('ccs.stock.restock',$part->id) }}" onclick="event.stopPropagation()" aria-label="{{ __('Restock') }} {{ $part->name }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>{{ __('Restock') }}</a>@else<span>—</span>@endif</td>
            </tr>
          @empty
            <tr class="r68-empty-row"><td colspan="11"><div class="empty">{{ __('No matching stock items.') }}</div></td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
      <div style="margin-top:12px">{{ $parts->links() }}</div>
    </section>

    <section class="card r70-stock-chart-card" style="padding:18px">
      <h2 style="margin:0 0 4px">{{ __('Stock quantities by item') }}</h2>
      <p class="mini" style="margin:0 0 12px">{{ __('Live available units vs minimum stock level from database') }}</p>
      <div class="stock-chart-wrap">
        @if($allStockForChart->isNotEmpty())
          @php $w = max(560, $allStockForChart->count() * 96); $h = 220; $padL = 44; $plotW = $w - 64; $plotH = 140; $slotW = $plotW / $allStockForChart->count(); $barW = min(44, $slotW * 0.55); @endphp
          <svg class="chart" viewBox="0 0 {{ $w }} {{ $h }}">
            @foreach($allStockForChart as $idx => $it)
              @php
                $q = (int)$it->quantity_on_hand;
                $m = (int)$it->reorder_level;
                $cx = $padL + $idx * $slotW + $slotW / 2;
                $bh = max(3, ($q / $maxQty) * $plotH);
                $y = 26 + $plotH - $bh;
                $color = $q === 0 ? '#ef4444' : ($q <= $m ? '#f97316' : '#22c55e');
                $short = mb_strlen($it->name) > 12 ? mb_substr($it->name, 0, 11) . '…' : $it->name;
              @endphp
              <rect x="{{ $cx - $barW/2 }}" y="{{ $y }}" width="{{ $barW }}" height="{{ $bh }}" rx="5" fill="{{ $color }}"></rect>
              <text x="{{ $cx }}" y="{{ $y - 6 }}" text-anchor="middle" fill="currentColor" font-size="11" font-weight="700">{{ $q }}</text>
              <text x="{{ $cx }}" y="{{ $h - 22 }}" text-anchor="middle" fill="currentColor" font-size="11">{{ $short }}</text>
              <text x="{{ $cx }}" y="{{ $h - 8 }}" text-anchor="middle" fill="#94a3b8" font-size="10">{{ $it->sku }}</text>
            @endforeach
          </svg>
        @endif
      </div>
    </section>
  </div>

  <section class="card stock-detail-panel" style="padding:18px" id="v2StockPanel">
    <div class="cardhead" style="padding:0 0 12px;border-bottom:1px solid var(--line);margin-bottom:12px">
      <div>
        <h2 id="v2SpName" style="margin:0">{{ $firstPart->name ?? __('Select a stock item') }}</h2>
        <p class="mini" style="margin:3px 0 0">{{ __('Stock item details') }}</p>
      </div>
    </div>
    <div class="stock-detail-list">
      <div class="stock-detail-row"><span>{{ __('Item Code') }}</span><b id="v2SpCode">{{ $firstPart->sku ?? '—' }}</b></div><div class="stock-detail-row"><span>{{ __('Barcode') }}</span><b id="v2SpBarcode">{{ $firstPart->barcode ?? '—' }}</b></div><div class="stock-detail-row"><span>{{ __('Condition') }}</span><b id="v2SpCondition">{{ $firstPart->condition ?? '—' }}</b></div>
      <div class="stock-detail-row"><span>{{ __('Category') }}</span><b id="v2SpCategory">{{ $firstPart->category ?? '—' }}</b></div>
      <div class="stock-detail-row"><span>{{ __('Available Quantity') }}</span><b id="v2SpQty">{{ $firstPart ? (int)$firstPart->quantity_on_hand : '—' }}</b></div>
      <div class="stock-detail-row"><span>{{ __('Minimum Stock Level') }}</span><b id="v2SpMin">{{ $firstPart ? (int)$firstPart->reorder_level : '—' }}</b></div>
      <div class="stock-detail-row"><span>{{ __('Unit Price') }}</span><b id="v2SpCost">{{ $firstPart ? 'LKR ' . number_format((float)($firstPart->purchase_price_lkr ?? 0), 2) : '—' }}</b></div>
      <div class="stock-detail-row"><span>{{ __('Selling Price') }}</span><b id="v2SpPrice">{{ $firstPart ? 'LKR ' . number_format((float)($firstPart->selling_price_lkr ?? 0), 2) : '—' }}</b></div>
      <div class="stock-detail-row"><span>{{ __('Stock Value') }}</span><b id="v2SpValue">{{ $firstPart ? 'LKR ' . number_format((int)$firstPart->quantity_on_hand * (float)($firstPart->purchase_price_lkr ?? 0), 2) : '—' }}</b></div>
      <div class="stock-detail-row"><span>{{ __('Stock Status') }}</span><b id="v2SpStatus">{{ $firstPart ? (!$firstPart->active ? __('Inactive') : ((int)$firstPart->quantity_on_hand <= 0 ? __('Out of Stock') : ((int)$firstPart->quantity_on_hand <= (int)$firstPart->reorder_level ? __('Low stock') : __('In stock')))) : '—' }}</b></div>
    </div>
  </section>
</div>

</div>
<dialog class="directory-dialog r3-record-dialog r8-stock-dialog" id="newStock" aria-labelledby="r8StockTitle">
  <div class="modalhead"><div><h2 id="r8StockTitle">{{ __('New Stock Item') }}</h2><p class="muted r8-stock-subtitle">{{ __('Add item details, opening quantity and serial numbers.') }}</p></div><button type="button" class="btn secondary" data-r3-close aria-label="{{ __('Close') }}">✕</button></div>
  <form method="POST" action="{{ route('ccs.stock.create') }}" id="r7StockForm" class="r8-stock-form" data-r8-stock-create>
    @csrf
    <input type="hidden" name="rules_submission" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
    <input type="hidden" name="rules_dialog" value="newStock"><input type="hidden" name="rules_dialog_form" value="0">
    <div class="modalbody r8-stock-body">
    <div class="formgrid">
      <div class="field"><label for="r7Sku">{{ __('Item Code') }} *</label><input id="r7Sku" name="sku" required maxlength="60" data-input-english value="{{ old('sku') }}"></div>
      <div class="field"><label for="r7Barcode">{{ __('Barcode') }}</label><input id="r7Barcode" name="barcode" maxlength="150" data-input-english value="{{ old('barcode') }}" placeholder="{{ __('Scan or type barcode') }}"></div>
      <div class="field"><label for="r7StockName">{{ __('Item Name') }} *</label><input id="r7StockName" name="name" required maxlength="150" value="{{ old('name') }}"></div>
      <div class="field"><label>{{ __('Category') }}</label><input name="category" maxlength="80" value="{{ old('category') }}"></div>
      <div class="field"><label for="r7Condition">{{ __('Condition') }}</label><select name="condition" id="r7Condition"><option value="">{{ __('Select condition') }}</option>@foreach(['Genuine','Reconditioned'] as $condition)<option value="{{ $condition }}" @selected(old('condition')===$condition)>{{ __($condition) }}</option>@endforeach</select></div>
      <div class="field"><label>{{ __('Supplier') }}</label><input name="supplier" maxlength="150" value="{{ old('supplier') }}"></div>
      <div class="field"><label>{{ __('Available Quantity') }} *</label><input name="quantity" type="number" min="0" max="10000" step="1" required value="{{ old('quantity',1) }}"></div>
      <div class="field"><label>{{ __('Minimum Stock Level') }} *</label><input name="reorder_level" type="number" min="0" max="10000" step="1" required value="{{ old('reorder_level',0) }}"></div>
      <div class="field"><label>{{ __('Unit Price (LKR)') }}</label><input name="purchase_price_lkr" type="number" min="0" max="99999999" step="0.01" value="{{ old('purchase_price_lkr') }}"></div>
      <div class="field"><label>{{ __('Selling Price (LKR)') }} *</label><input name="selling_price_lkr" type="number" min="0" max="99999999" step="0.01" required value="{{ old('selling_price_lkr') }}"></div>
      <div class="field"><label>{{ __('Item Year') }}</label><input name="item_year" maxlength="50" value="{{ old('item_year') }}"></div>
      <div class="field"><label>{{ __('Warranty package') }}</label><select name="default_warranty_rule_id"><option value="">{{ __('No automatic warranty') }}</option>@foreach($warrantyPackages as $package)<option value="{{ $package->id }}" @selected((string)old('default_warranty_rule_id')===(string)$package->id)>{{ $package->name }}</option>@endforeach</select></div>
      <section class="field full r8-stock-section" aria-labelledby="r8SerialTitle">
        <div class="r8-stock-section-head"><div><h3 id="r8SerialTitle">{{ __('Serial tracking') }}</h3><p>{{ __('Choose how this item is tracked in stock and at POS.') }}</p></div></div>
        <div class="r8-stock-switches">
          <label class="r8-stock-switch-row"><span><strong>{{ __('Has Serial Number') }}</strong><small>{{ __('Track each individual unit.') }}</small></span><span class="r8-toggle"><input type="checkbox" role="switch" name="has_serial" value="1" @checked(old('has_serial'))><span class="r8-toggle-track" aria-hidden="true"></span></span></label>
          <label class="r8-stock-switch-row"><span><strong>{{ __('Battery module') }}</strong><small>{{ __('Requires individual serial tracking.') }}</small></span><span class="r8-toggle"><input type="checkbox" role="switch" name="is_battery_module" value="1" @checked(old('is_battery_module'))><span class="r8-toggle-track" aria-hidden="true"></span></span></label>
          <label class="r8-stock-switch-row"><span><strong>{{ __('Enter serial at POS (sealed packs)') }}</strong><small>{{ __('Turn off to enter actual serial numbers now.') }}</small></span><span class="r8-toggle"><input type="checkbox" role="switch" name="serial_on_sale" value="1" @checked(old('serial_on_sale'))><span class="r8-toggle-track" aria-hidden="true"></span></span></label>
        </div>
        <p id="r8SerialMode" class="r8-stock-mode" aria-live="polite"></p>
        <div id="r7SerialField" class="r8-serial-field">
          <div class="r8-stock-section-head"><h3>{{ __('Serial numbers') }}</h3><span class="r8-serial-count" id="r8SerialCount" aria-live="polite"></span></div>
          <div id="r8SerialEditor" hidden>
            <label for="r8SerialInput">{{ __('Scan or enter one serial number') }}</label>
            <div class="r8-serial-add"><input id="r8SerialInput" type="text" maxlength="100" autocomplete="off" data-input-english placeholder="{{ __('Enter serial number') }}"><button type="button" class="btn primary" id="r8AddSerial">+ {{ __('Add') }}</button></div>
            <p id="r8SerialMessage" class="r8-serial-message" role="status" aria-live="polite" hidden></p>
            <ol id="r8SerialList" class="r8-serial-list"></ol>
            <p id="r8SerialEmpty" class="muted r8-serial-empty">{{ __('No serial numbers added yet.') }}</p>
          </div>
          <label for="r7Serials" id="r8SerialFallbackLabel">{{ __('Actual serial numbers, one per line') }}</label>
          <textarea name="serials" id="r7Serials" rows="4" maxlength="21000" data-input-english>{{ old('serials') }}</textarea>
          <small class="muted">{{ __('For serial entry now, add one unique serial for each available unit (maximum 200 per save).') }}</small>
        </div>
      </section>
      <section class="field full r8-stock-section r8-price-warning" id="r8PriceWarning">
        <label class="r8-stock-switch-row"><span><strong>{{ __('Confirm price warning') }}</strong><small>{{ __('Only confirm if zero selling price or selling below cost is intentional.') }}</small></span><span class="r8-toggle"><input type="checkbox" role="switch" name="rules_price_confirm" value="1" @checked(old('rules_price_confirm'))><span class="r8-toggle-track" aria-hidden="true"></span></span></label>
      </section>
      <p class="field full muted r8-warranty-note">{{ __('No warranty package selected means no automatic customer warranty card.') }}</p>
    </div>
    </div>
    <div id="r8StockMessage" class="r8-stock-message" role="alert" hidden tabindex="-1"></div>
    <div class="modalfoot"><button type="button" class="btn secondary" data-r3-close>{{ __('Cancel') }}</button><button type="submit" id="r8SaveStock" class="btn primary">{{ __('Save Stock Item') }}</button></div>
  </form>
</dialog>

<script>
function selectV2StockRow(tr) {
  document.querySelectorAll('tr.row-selected').forEach(r => r.classList.remove('row-selected'));
  tr.classList.add('row-selected');
  document.getElementById('v2SpName').textContent = tr.dataset.name;
  document.getElementById('v2SpCode').textContent = tr.dataset.code;
  document.getElementById('v2SpBarcode').textContent = tr.dataset.barcode;
  document.getElementById('v2SpCondition').textContent = tr.dataset.condition;
  document.getElementById('v2SpCategory').textContent = tr.dataset.category;
  document.getElementById('v2SpQty').textContent = tr.dataset.qty;
  document.getElementById('v2SpMin').textContent = tr.dataset.min;
  document.getElementById('v2SpCost').textContent = tr.dataset.cost;
  document.getElementById('v2SpPrice').textContent = tr.dataset.price;
  document.getElementById('v2SpValue').textContent = tr.dataset.value;
  document.getElementById('v2SpStatus').textContent = tr.dataset.status;
}
</script>
@endsection