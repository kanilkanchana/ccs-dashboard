@if($reviewHistory->isEmpty())
    <p>{{ __('No review activity yet.') }}</p>
@else
    <ol style="list-style:none;padding:0;margin:0">
        @foreach($reviewHistory as $entry)
            @php
                $review = json_decode((string) $entry->metadata, true);
                $review = is_array($review) ? $review : [];
            @endphp
            <li style="padding:10px 0;overflow-wrap:anywhere">
                @if($entry->action === 'website_request_vehicle_saved')
<strong>{{ __('Vehicle saved') }}</strong>
@elseif($entry->action === 'website_request_linked')
                    <strong>{{ __('Linked to job') }}</strong>
                @elseif(isset($review['from'], $review['to']) && $review['from'] !== $review['to'])
                    <strong>{{ __(ucfirst(str_replace('_', ' ', $review['from']))) }}
                        → {{ __(ucfirst(str_replace('_', ' ', $review['to']))) }}</strong>
                @else
                    <strong>{{ __('Review saved') }}</strong>
                @endif
                <br><small>{{ $entry->staff_name ?: __('Staff') }} · {{ $entry->created_at }}</small>
                @if(!$compact && !empty($review['confirmed_date']))
                    <div>{{ __('Agreed visit') }} {{ $review['confirmed_date'] }} {{ $review['confirmed_time'] ?? '' }}</div>
                @endif
                @if(!$compact && !empty($review['notes_changed']))
                    <p style="white-space:pre-wrap">{{ $review['notes'] ?: __('Internal notes cleared.') }}</p>
                @endif
            </li>
        @endforeach
    </ol>
    @unless($compact)
        {{ $reviewHistory->links() }}
    @endunless
@endif
