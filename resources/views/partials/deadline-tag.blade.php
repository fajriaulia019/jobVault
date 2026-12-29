@php
    $deadlineTags = [
        'expired' => ['Kedaluwarsa', 'border-alert-ink/40 bg-alert-bg text-alert-ink'],
        'critical' => ['Kurang dari 24 jam', 'border-alert-ink/40 bg-alert-bg text-alert-ink'],
        'high' => ['1-3 hari lagi', 'border-warn-ink/40 bg-warn-bg text-warn-ink'],
        'medium' => ['4-7 hari lagi', 'border-note-ink/40 bg-note-bg text-note-ink'],
        'normal' => ['Lebih dari 7 hari', 'border-ok-ink/40 bg-ok-bg text-ok-ink'],
    ];
    [$label, $classes] = $deadlineTags[$urgency] ?? [null, ''];
@endphp
@if($label)
    <span class="tag {{ $classes }}">
        {{ $label }}
    </span>
@endif
