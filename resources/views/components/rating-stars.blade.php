@props(['rating' => 0])
<span class="inline-flex items-center gap-1 text-sm text-gold-700" aria-label="Rating {{ number_format((float) $rating, 1) }} dari 5"><span aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span><span class="text-xs text-ink-faint">{{ number_format((float) $rating, 1) }}</span></span>
