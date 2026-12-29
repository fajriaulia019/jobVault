@php
    $statusTags = [
        'saved' => ['Tersimpan', 'border-rule bg-paper text-muted'],
        'interested' => ['Tertarik', 'border-info-ink/30 bg-info-bg text-info-ink'],
        'applied' => ['Dilamar', 'border-ok-ink/30 bg-ok-bg text-ok-ink'],
        'assessment' => ['Assessment', 'border-warn-ink/30 bg-warn-bg text-warn-ink'],
        'interview' => ['Interview', 'border-info-ink/30 bg-info-bg text-info-ink'],
        'offered' => ['Ditawarkan', 'border-ok-ink/50 bg-ok-bg font-semibold text-ok-ink'],
        'rejected' => ['Ditolak', 'border-alert-ink/30 bg-alert-bg text-alert-ink'],
        'withdrawn' => ['Dibatalkan', 'border-rule bg-gray-200 text-muted'],
    ];
    [$label, $classes] = $statusTags[$status] ?? [ucfirst((string) $status), 'border-rule bg-paper text-ink'];
@endphp
<span class="tag {{ $classes }}">{{ $label }}</span>
