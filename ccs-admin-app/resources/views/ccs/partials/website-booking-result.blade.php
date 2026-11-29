@php($bookingResult = session('website_booking_result'))
@if($bookingResult && (int) $bookingResult['request_id'] === (int) $item->id)
    <div role="status" style="margin:12px 0;padding:14px 16px;color:#dcfce7;background:#10352b;border:1px solid #36865e;border-radius:10px">
        <strong>{{ $item->status === 'cancelled' ? 'Request cancelled' : 'Review saved' }}</strong>
        @foreach($bookingResult['messages'] as $message)
            <p>{{ $message }}</p>
        @endforeach
        @if(!empty($bookingResult['whatsapp_url']))
            <a class="btn secondary" target="_blank" rel="noopener noreferrer" href="{{ $bookingResult['whatsapp_url'] }}">Open WhatsApp message</a>
        @endif
    </div>
@endif

@if(session('show_booking_vehicle_modal'))
    <script>
    window.addEventListener('load', () => {
        const headings = Array.from(document.querySelectorAll('h2, h3'));
        const heading = headings.find((element) =>
            element.textContent.trim() === 'Add a new vehicle / customer' &&
            element.getClientRects().length > 0
        );
        if (!heading) return;
        heading.style.scrollMarginTop = '110px';
        heading.scrollIntoView({ block: 'start' });
    }, { once: true });
    </script>
@endif