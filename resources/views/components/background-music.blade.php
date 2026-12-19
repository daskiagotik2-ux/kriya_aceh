@php($backgroundMusicUrl = $siteSettings->backgroundMusicUrl())
@if($backgroundMusicUrl)
    <div id="background-music-player" data-turbo-permanent class="fixed bottom-24 left-4 z-50 sm:bottom-5 sm:left-5">
        <button
            type="button"
            class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/20 bg-night/90 px-4 py-2.5 text-sm font-semibold text-white shadow-lg backdrop-blur transition hover:bg-night focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold"
            data-background-music-toggle
            data-play-label="{{ __('ui.background_music_play') }}"
            data-pause-label="{{ __('ui.background_music_pause') }}"
            data-interaction-required="{{ __('ui.background_music_interaction_required') }}"
            data-load-failed="{{ __('ui.background_music_load_failed') }}"
            aria-label="{{ __('ui.background_music_play') }}"
            aria-pressed="false"
        >
            <svg data-background-music-play-icon aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor">
                <path d="M8 5.5v13l10-6.5-10-6.5Z"/>
            </svg>
            <svg data-background-music-pause-icon aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor" hidden>
                <path d="M6 5h4v14H6zm8 0h4v14h-4z"/>
            </svg>
            <span data-background-music-label>{{ __('ui.background_music_play') }}</span>
        </button>
        <audio data-background-music preload="auto" aria-hidden="true">
            <source src="{{ $backgroundMusicUrl }}" type="audio/mpeg">
        </audio>
        <span class="sr-only" data-background-music-status aria-live="polite"></span>
    </div>
@endif
