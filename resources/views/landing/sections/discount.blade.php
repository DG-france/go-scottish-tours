{{-- Organizer / honeymoon discount band. --}}
<x-discount-band id="dc-{{ $n }}" :eyebrow="$s['eyebrow'] ?? 'Organizer Discount'" :title="$s['title'] ?? ''" :accent="$s['accent'] ?? null" :stacked="true"
    :button="$s['button'] ?? 'Claim Your Discount'" :modal-title="$s['eyebrow'] ?? 'Claim your discount'"
    :prefill="'I'd like to claim the '.strtolower($s['eyebrow'] ?? 'organizer discount').'.'">{{ $s['text'] ?? '' }}</x-discount-band>
