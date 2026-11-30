@php($bookingWhatsApp = app(\App\Services\CcsWebsiteBookingConfirmation::class)->recipient($item))
<div class="fields" style="margin-bottom:12px">
    <label>Customer WhatsApp
        <input type="tel" readonly value="{{ $bookingWhatsApp ? '+'.$bookingWhatsApp : '' }}" placeholder="No valid number on this request">
        <small>{{ !empty($item->whatsapp) ? 'From the website request.' : 'Uses the submitted phone number if available.' }}</small>
    </label>
    <label>Customer email (optional)
        <input type="email" name="booking_email" autocomplete="email" maxlength="254"
            value="{{ old('booking_email', $item->email ?? '') }}" placeholder="customer@example.com">
    </label>
</div>
