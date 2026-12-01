@props([
    'id',
    'title',
    'subtitle' => null,
    'maxWidth' => 'max-w-md',
    'titleId' => null,
])

@php
    $resolvedTitleId = $titleId ?? $id.'-title';
@endphp

<div id="{{ $id }}"
     class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-ink-950/60 backdrop-blur-xs"
     role="dialog"
     aria-modal="true"
     aria-labelledby="{{ $resolvedTitleId }}"
     aria-hidden="true">
    <div class="w-full {{ $maxWidth }} bg-surface rounded-[12px] border border-line p-5 sm:p-6 shadow-xl relative" data-modal-panel>
        <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-start gap-3 min-w-0">
                @isset($icon)
                    {{ $icon }}
                @endisset
                <div class="min-w-0">
                    <h2 id="{{ $resolvedTitleId }}" data-modal-title class="font-display text-lg font-semibold text-text leading-snug">
                        {{ $title }}
                    </h2>
                    @if ($subtitle)
                        <p class="text-xs text-text-muted mt-0.5">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>

            <button type="button"
                    data-modal-close="{{ $id }}"
                    class="inline-flex items-center justify-center min-h-11 min-w-11 -mt-2 -mr-2 text-text-muted hover:text-text hover:bg-sunken rounded-md focus-visible:outline-2 focus-visible:outline-pine-700 shrink-0"
                    aria-label="Tutup jendela dialog">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div>
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="mt-6 pt-4 border-t border-line flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
