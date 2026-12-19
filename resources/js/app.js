import './bootstrap';

import * as Turbo from '@hotwired/turbo';

const navigationEntry = performance.getEntriesByType('navigation')[0];
if (document.body?.dataset.isHomePage === 'true' && navigationEntry?.type === 'reload') {
    window.location.replace(document.body.dataset.landingUrl ?? '/');
}

let pageListenerCleanup = [];
let backgroundMusicInitialized = false;

function addPageListener(target, type, listener, options) {
    target.addEventListener(type, listener, options);
    pageListenerCleanup.push(() => target.removeEventListener(type, listener, options));
}

const setPageTransitionOverlay = (visible) => {
    const overlay = document.querySelector('[data-page-transition-overlay]');
    if (!(overlay instanceof HTMLElement)) return;

    overlay.classList.toggle('opacity-0', !visible);
    overlay.classList.toggle('opacity-100', visible);
};

document.addEventListener('turbo:before-visit', () => setPageTransitionOverlay(true));
document.addEventListener('turbo:before-cache', () => setPageTransitionOverlay(false));
document.addEventListener('turbo:load', () => {
    setPageTransitionOverlay(false);
    pageListenerCleanup.forEach((cleanup) => cleanup());
    pageListenerCleanup = [];
    initializePage();
});

Turbo.start();

function initializePage() {
const uiText = document.body?.dataset ?? {};
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const siteHeader = document.querySelector('[data-site-header]');

document.querySelectorAll('[data-hero-background-video]').forEach((video) => {
    const showFallbackImage = () => {
        video.hidden = true;
        console.error('Hero background video failed to load; using the fallback image.', video.error);
    };

    video.addEventListener('error', showFallbackImage, { once: true });
    if (video.error) showFallbackImage();
});

const backgroundMusic = document.querySelector('[data-background-music]');
const backgroundMusicToggle = document.querySelector('[data-background-music-toggle]');

if (
    !backgroundMusicInitialized
    && backgroundMusic instanceof HTMLAudioElement
    && backgroundMusicToggle instanceof HTMLButtonElement
) {
    backgroundMusicInitialized = true;
    const musicLabel = backgroundMusicToggle.querySelector('[data-background-music-label]');
    const playIcon = backgroundMusicToggle.querySelector('[data-background-music-play-icon]');
    const pauseIcon = backgroundMusicToggle.querySelector('[data-background-music-pause-icon]');
    const musicStatus = document.querySelector('[data-background-music-status]');
    const musicSource = backgroundMusic.querySelector('source')?.getAttribute('src') ?? 'default';
    const storagePrefix = `kriya-background-music:${musicSource}`;
    const preferenceKey = `${storagePrefix}:preference`;
    const positionKey = `${storagePrefix}:position`;
    const finishedKey = `${storagePrefix}:finished`;
    let storageAvailable = true;
    let playPending = false;
    let positionRestored = false;
    let lastPositionSave = 0;

    const readSessionValue = (key) => {
        if (!storageAvailable) return null;

        try {
            return sessionStorage.getItem(key);
        } catch (error) {
            storageAvailable = false;
            console.warn('Background music state could not be read.', error);
            return null;
        }
    };

    const writeSessionValue = (key, value) => {
        if (!storageAvailable) return;

        try {
            sessionStorage.setItem(key, value);
        } catch (error) {
            storageAvailable = false;
            console.warn('Background music state could not be saved.', error);
        }
    };

    const removeSessionValue = (key) => {
        if (!storageAvailable) return;

        try {
            sessionStorage.removeItem(key);
        } catch (error) {
            storageAvailable = false;
            console.warn('Background music state could not be cleared.', error);
        }
    };

    let preference = readSessionValue(preferenceKey);
    let playbackFinished = readSessionValue(finishedKey) === 'true';
    const storedPosition = Number(readSessionValue(positionKey));
    let savedPosition = Number.isFinite(storedPosition) && storedPosition > 0 ? storedPosition : 0;

    const updateMusicControl = (isPlaying, statusMessage = '') => {
        const label = isPlaying
            ? backgroundMusicToggle.dataset.pauseLabel
            : backgroundMusicToggle.dataset.playLabel;

        backgroundMusicToggle.setAttribute('aria-pressed', String(isPlaying));
        backgroundMusicToggle.setAttribute('aria-label', label ?? '');
        if (musicLabel instanceof HTMLElement && label) musicLabel.textContent = label;
        if (playIcon instanceof SVGElement) playIcon.hidden = isPlaying;
        if (pauseIcon instanceof SVGElement) pauseIcon.hidden = !isPlaying;
        if (musicStatus instanceof HTMLElement) musicStatus.textContent = statusMessage;
    };

    const restorePlaybackPosition = () => {
        if (positionRestored || backgroundMusic.readyState < HTMLMediaElement.HAVE_METADATA) return;

        positionRestored = true;
        if (playbackFinished || savedPosition <= 0) return;

        if (Number.isFinite(backgroundMusic.duration) && savedPosition >= backgroundMusic.duration - 0.1) {
            playbackFinished = true;
            writeSessionValue(finishedKey, 'true');
            removeSessionValue(positionKey);
            return;
        }

        backgroundMusic.currentTime = savedPosition;
    };

    backgroundMusic.addEventListener('loadedmetadata', restorePlaybackPosition);
    restorePlaybackPosition();

    const savePlaybackPosition = () => {
        if (playbackFinished || backgroundMusic.ended || !Number.isFinite(backgroundMusic.currentTime)) return;

        savedPosition = backgroundMusic.currentTime;
        writeSessionValue(positionKey, String(savedPosition));
    };

    const savePlaybackPositionWhilePlaying = () => {
        if (Date.now() - lastPositionSave < 1000) return;

        lastPositionSave = Date.now();
        savePlaybackPosition();
    };

    const startBackgroundMusic = async (rememberChoice) => {
        if (playPending || !backgroundMusic.paused) return;
        if (playbackFinished && !rememberChoice) return;

        if (playbackFinished) {
            playbackFinished = false;
            savedPosition = 0;
            positionRestored = true;
            removeSessionValue(finishedKey);
            removeSessionValue(positionKey);
            if (backgroundMusic.readyState >= HTMLMediaElement.HAVE_METADATA) {
                backgroundMusic.currentTime = 0;
            }
        }

        if (rememberChoice) {
            preference = 'enabled';
            writeSessionValue(preferenceKey, preference);
        }
        playPending = true;

        try {
            await backgroundMusic.play();
            updateMusicControl(true);
        } catch (error) {
            const blockedByBrowser = error instanceof DOMException && error.name === 'NotAllowedError';
            const statusMessage = blockedByBrowser
                ? backgroundMusicToggle.dataset.interactionRequired
                : backgroundMusicToggle.dataset.loadFailed;

            updateMusicControl(false, statusMessage ?? '');
            if (!blockedByBrowser) console.error('Background music could not be played.', error);
        } finally {
            playPending = false;
        }
    };

    backgroundMusic.addEventListener('play', () => updateMusicControl(true));
    backgroundMusic.addEventListener('pause', () => updateMusicControl(false));
    backgroundMusic.addEventListener('timeupdate', savePlaybackPositionWhilePlaying);
    backgroundMusic.addEventListener('ended', () => {
        playbackFinished = true;
        savedPosition = 0;
        writeSessionValue(finishedKey, 'true');
        removeSessionValue(positionKey);
        updateMusicControl(false);
    });
    backgroundMusic.addEventListener('error', () => {
        updateMusicControl(false, backgroundMusicToggle.dataset.loadFailed ?? '');
        console.error('Background music failed to load.', backgroundMusic.error);
    });
    window.addEventListener('pagehide', savePlaybackPosition);

    backgroundMusicToggle.addEventListener('click', () => {
        if (backgroundMusic.paused) {
            void startBackgroundMusic(true);
            return;
        }

        savePlaybackPosition();
        backgroundMusic.pause();
        preference = 'disabled';
        writeSessionValue(preferenceKey, preference);
        updateMusicControl(false);
    });

    const startAfterInteraction = (event) => {
        if (preference === 'disabled') return;
        if (playbackFinished) return;
        if (event.target instanceof Node && backgroundMusicToggle.contains(event.target)) return;

        void startBackgroundMusic(true);
    };

    if (preference !== 'disabled' && !playbackFinished) {
        document.addEventListener('pointerdown', startAfterInteraction);
        document.addEventListener('keydown', startAfterInteraction);
        document.addEventListener('touchstart', startAfterInteraction, { passive: true });

        void startBackgroundMusic(false);
    }
}

document.querySelectorAll('[data-account-menu]').forEach((menu) => {
    addPageListener(document, 'click', (event) => {
        if (event.target instanceof Node && !menu.contains(event.target)) {
            menu.removeAttribute('open');
        }
    });

    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu instanceof HTMLDetailsElement && menu.open) {
            menu.open = false;
            menu.querySelector('summary')?.focus();
        }
    });
});

document.querySelectorAll('[data-header-search-toggle]').forEach((toggle) => {
    const form = document.getElementById(toggle.getAttribute('aria-controls'));
    const input = form?.querySelector('input[type="search"]');

    if (!(toggle instanceof HTMLButtonElement) || !(form instanceof HTMLFormElement) || !(input instanceof HTMLInputElement)) {
        return;
    }

    const setOpen = (open, focus = false) => {
        form.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));

        if (open && focus) {
            input.focus({ preventScroll: true });
        }
    };

    toggle.addEventListener('click', () => {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true', true);
    });

    form.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;

        event.preventDefault();
        setOpen(false);
        toggle.focus();
    });

    addPageListener(document, 'click', (event) => {
        if (event.target instanceof Node && !form.contains(event.target) && !toggle.contains(event.target)) {
            setOpen(false);
        }
    });
});

document.querySelectorAll('[data-intro-exit]').forEach((form) => {
    let isLeaving = false;

    form.addEventListener('submit', (event) => {
        if (reduceMotion || isLeaving || !(form instanceof HTMLFormElement)) {
            return;
        }

        event.preventDefault();
        isLeaving = true;
        document.querySelector('[data-heritage-intro]')?.classList.add('is-leaving');

        window.setTimeout(() => {
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }, 650);
    });
});

const introArtwork = document.querySelector('.intro-artwork');
if (introArtwork instanceof HTMLElement && !reduceMotion && window.matchMedia('(pointer: fine)').matches) {
    let pointerFrame = 0;

    introArtwork.addEventListener('pointermove', (event) => {
        if (pointerFrame) {
            window.cancelAnimationFrame(pointerFrame);
        }

        pointerFrame = window.requestAnimationFrame(() => {
            const bounds = introArtwork.getBoundingClientRect();
            const x = ((event.clientX - bounds.left) / bounds.width - 0.5) * 10;
            const y = ((event.clientY - bounds.top) / bounds.height - 0.5) * 10;

            introArtwork.style.setProperty('--intro-parallax-x', `${x.toFixed(2)}px`);
            introArtwork.style.setProperty('--intro-parallax-y', `${y.toFixed(2)}px`);
            pointerFrame = 0;
        });
    });

    introArtwork.addEventListener('pointerleave', () => {
        introArtwork.style.setProperty('--intro-parallax-x', '0px');
        introArtwork.style.setProperty('--intro-parallax-y', '0px');
    });
}

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const password = document.getElementById(toggle.getAttribute('aria-controls'));
    const eye = toggle.querySelector('[data-password-eye]');
    const eyeOff = toggle.querySelector('[data-password-eye-off]');

    if (!(password instanceof HTMLInputElement) || !eye || !eyeOff) {
        return;
    }

    toggle.addEventListener('click', () => {
        const revealPassword = password.type === 'password';

        password.type = revealPassword ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(revealPassword));
        toggle.setAttribute('aria-label', revealPassword ? uiText.passwordHide : uiText.passwordShow);
        eye.hidden = revealPassword;
        eyeOff.hidden = !revealPassword;
    });
});

const catalogSearchInput = document.querySelector('#catalog-search');
if (catalogSearchInput instanceof HTMLInputElement && window.location.hash === '#catalog-search') {
    catalogSearchInput.focus({ preventScroll: true });
}

document.querySelectorAll('[data-catalog-products]').forEach((productGrid) => {
    const viewButtons = Array.from(document.querySelectorAll('[data-catalog-view]'));

    viewButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const isList = button.dataset.catalogView === 'list';

            productGrid.classList.toggle('is-list', isList);
            viewButtons.forEach((viewButton) => {
                const isActive = viewButton === button;

                viewButton.classList.toggle('is-active', isActive);
                viewButton.setAttribute('aria-pressed', String(isActive));
            });
        });
    });
});

document.querySelectorAll('[data-product-suggest-input]').forEach((input) => {
    if (!(input instanceof HTMLInputElement)) return;

    const suggestions = document.querySelector(`[data-product-suggestions][id="${input.getAttribute('aria-controls')}"]`);
    const status = input.closest('.catalog-search-autocomplete')?.querySelector('[data-product-suggest-status]');
    if (!(suggestions instanceof HTMLElement)) return;

    let debounce;
    let activeRequest;

    const closeSuggestions = () => {
        suggestions.replaceChildren();
        suggestions.hidden = true;
        input.setAttribute('aria-expanded', 'false');
    };

    input.addEventListener('input', () => {
        window.clearTimeout(debounce);
        activeRequest?.abort();

        const query = input.value.trim();
        if (query.length < 2) {
            closeSuggestions();
            if (status) status.textContent = '';
            return;
        }

        debounce = window.setTimeout(async () => {
            activeRequest = new AbortController();
            const url = new URL(input.dataset.suggestUrl, window.location.origin);
            url.searchParams.set('q', query);

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: activeRequest.signal,
                });
                if (!response.ok) throw new Error(`Saran pencarian gagal dimuat (${response.status}).`);

                const results = await response.json();
                if (!Array.isArray(results)) throw new Error('Format saran pencarian tidak valid.');
                suggestions.replaceChildren();
                results.forEach((result) => {
                    if (typeof result.name !== 'string' || typeof result.url !== 'string') return;

                    const link = document.createElement('a');
                    link.className = 'catalog-search-suggestion';
                    link.href = result.url;
                    link.textContent = result.name;
                    link.setAttribute('role', 'option');
                    suggestions.append(link);
                });
                suggestions.hidden = suggestions.childElementCount === 0;
                input.setAttribute('aria-expanded', String(!suggestions.hidden));
                if (status) {
                    status.textContent = suggestions.hidden
                        ? uiText.noProductSuggestions
                        : uiText.productSuggestionsCount.replace(':count', String(suggestions.childElementCount));
                }
            } catch (error) {
                if (error instanceof DOMException && error.name === 'AbortError') return;
                closeSuggestions();
                if (status) status.textContent = uiText.productSuggestionsUnavailable;
            }
        }, 180);
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeSuggestions();
    });

    addPageListener(document, 'click', (event) => {
        if (event.target instanceof Node && !input.closest('.catalog-search-autocomplete')?.contains(event.target)) {
            closeSuggestions();
        }
    });
});

document.querySelectorAll('[data-share-product]').forEach((button) => {
    button.addEventListener('click', async () => {
        const title = button.dataset.shareTitle || document.title;
        const url = button.dataset.shareUrl || window.location.href;
        const status = button.parentElement?.querySelector('[data-share-status]');

        if (typeof navigator.share === 'function') {
            try {
                await navigator.share({ title, url });
                if (status) status.textContent = uiText.productShareSuccess;
                return;
            } catch (error) {
                if (error instanceof DOMException && error.name === 'AbortError') return;
            }
        }

        try {
            if (!navigator.clipboard?.writeText) throw new Error('Clipboard tidak tersedia.');
            await navigator.clipboard.writeText(url);
            if (status) status.textContent = uiText.productShareCopied;
        } catch {
            if (status) status.textContent = uiText.copyProductLink.replace(':url', url);
        }
    });
});

document.querySelectorAll('[data-product-variant-list]').forEach((list) => {
    if (!(list instanceof HTMLElement)) return;

    const form = list.closest('form');
    const template = form?.querySelector('[data-product-variant-template]');
    const addButton = form?.querySelector('[data-add-product-variant]');
    if (!(template instanceof HTMLTemplateElement) || !(addButton instanceof HTMLButtonElement)) return;

    addButton.addEventListener('click', () => {
        const index = Number(list.dataset.nextIndex || 0);
        const row = template.innerHTML.split('__INDEX__').join(String(index));
        list.insertAdjacentHTML('beforeend', row);
        list.dataset.nextIndex = String(index + 1);
        list.querySelector('[data-product-variant-row]:last-child input')?.focus();
    });

    list.addEventListener('click', (event) => {
        const removeButton = event.target instanceof Element
            ? event.target.closest('[data-remove-product-variant]')
            : null;
        if (removeButton) removeButton.closest('[data-product-variant-row]')?.remove();
    });
});

document.querySelectorAll('[data-auto-save-product-images]').forEach((input) => {
    if (!(input instanceof HTMLInputElement)) return;

    const form = input.closest('form');
    const imageList = form?.querySelector('[data-product-image-list]');
    const status = form?.querySelector('[data-product-image-upload-status]');
    const submitButtons = Array.from(form?.querySelectorAll('button[type="submit"], button:not([type])') ?? []);
    if (!(form instanceof HTMLFormElement) || !(imageList instanceof HTMLElement) || !(status instanceof HTMLElement)) return;

    let uploading = false;

    const addImagePreview = (image) => {
        imageList.querySelectorAll('[data-product-image-primary]').forEach((label) => {
            label.textContent = '';
        });

        const label = document.createElement('label');
        label.className = 'rounded-xl border p-2 text-xs';
        label.dataset.productImageId = String(image.id);

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = 'existing_images[]';
        checkbox.value = String(image.id);
        checkbox.checked = true;

        const preview = document.createElement('img');
        preview.className = 'mt-2 h-20 w-20 rounded object-cover';
        preview.src = image.url;
        preview.alt = '';

        const primaryLabel = document.createElement('span');
        primaryLabel.dataset.productImagePrimary = '';
        primaryLabel.textContent = image.primary ? 'Foto utama' : '';

        label.append(checkbox, preview, primaryLabel);
        imageList.append(label);
    };

    form.addEventListener('submit', (event) => {
        if (!uploading) return;

        event.preventDefault();
        status.textContent = 'Tunggu sampai unggahan foto selesai sebelum menyimpan perubahan.';
    });

    input.addEventListener('change', async () => {
        const files = Array.from(input.files ?? []);
        if (files.length === 0) return;

        if (imageList.querySelectorAll('[data-product-image-id]').length + files.length > 6) {
            status.textContent = 'Maksimal 6 foto untuk setiap produk.';
            input.value = '';
            return;
        }

        const csrfToken = form.querySelector('input[name="_token"]');
        if (!(csrfToken instanceof HTMLInputElement) || !input.dataset.imageUploadUrl) {
            status.textContent = 'Form unggah foto belum siap. Muat ulang halaman dan coba lagi.';
            input.value = '';
            return;
        }

        uploading = true;
        input.disabled = true;
        form.dataset.imageUploading = 'true';
        submitButtons.forEach((button) => {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
        });

        let uploadedCount = 0;
        try {
            for (const [index, file] of files.entries()) {
                status.textContent = `Mengunggah foto ${index + 1} dari ${files.length}...`;
                const body = new FormData();
                body.append('image', file);
                body.append('is_primary', index === 0 ? '1' : '0');

                const response = await fetch(input.dataset.imageUploadUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken.value,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body,
                });
                let result = null;
                try {
                    result = await response.json();
                } catch {
                    throw new Error('Server tidak mengirim jawaban unggah foto yang valid.');
                }

                if (!response.ok) {
                    throw new Error(result?.errors?.image?.[0] ?? result?.message ?? `Foto gagal diunggah (${response.status}).`);
                }

                if (!Number.isInteger(result?.id) || typeof result.url !== 'string' || typeof result.primary !== 'boolean') {
                    throw new Error('Data foto dari server tidak lengkap.');
                }

                addImagePreview(result);
                uploadedCount += 1;
            }

            status.textContent = `${uploadedCount} foto berhasil disimpan dan langsung ditampilkan.`;
        } catch (error) {
            const message = error instanceof Error ? error.message : 'Foto gagal diunggah.';
            status.textContent = uploadedCount > 0
                ? `${uploadedCount} foto berhasil disimpan. ${message}`
                : message;
        } finally {
            input.value = '';
            input.disabled = false;
            uploading = false;
            delete form.dataset.imageUploading;
            submitButtons.forEach((button) => {
                button.disabled = false;
                button.removeAttribute('aria-busy');
            });
        }
    });
});

document.querySelectorAll('[data-mobile-bottom-nav]').forEach((nav) => {
    const accountMenu = nav.querySelector('[data-mobile-nav-account]');
    if (!(accountMenu instanceof HTMLDetailsElement)) return;

    accountMenu.addEventListener('toggle', () => {
        if (nav.dataset.pendingIndex) return;

        if (accountMenu.open) {
            nav.dataset.activeIndex = '4';
            nav.classList.add('is-account-open');
            return;
        }

        nav.dataset.activeIndex = nav.dataset.routeIndex || 'none';
        nav.classList.remove('is-account-open');
    });
});

document.querySelectorAll('[data-featured-carousel]').forEach((carousel) => {
    const viewport = carousel.querySelector('[data-carousel-viewport]');
    const track = carousel.querySelector('[data-carousel-track]');
    const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
    const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
    const previousButton = carousel.querySelector('[data-carousel-prev]');
    const nextButton = carousel.querySelector('[data-carousel-next]');
    const position = carousel.querySelector('[data-carousel-position]');

    if (!(viewport instanceof HTMLElement) || !(track instanceof HTMLElement) || slides.length === 0) {
        return;
    }

    let activeIndex = Math.floor(slides.length / 2);
    let pointer = null;
    let suppressClickUntil = 0;
    let lastHoverPoint = null;

    const getMetrics = () => {
        const slideWidth = slides[0].offsetWidth;
        const gap = Number.parseFloat(window.getComputedStyle(track).columnGap) || 0;
        const sidePadding = Math.max(0, (viewport.clientWidth - slideWidth) / 2);

        return { slideWidth, gap, sidePadding };
    };

    const updatePosition = () => {
        const { slideWidth, gap, sidePadding } = getMetrics();

        track.style.paddingInline = `${sidePadding}px`;
        track.style.setProperty(
            '--carousel-offset',
            `${-(activeIndex * (slideWidth + gap))}px`,
        );
    };

    const setActiveSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === activeIndex;

            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-current', isActive ? 'true' : 'false');
        });

        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === activeIndex;

            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-pressed', String(isActive));
        });

        if (position) {
            position.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
        }

        updatePosition();
    };

    previousButton?.addEventListener('click', () => setActiveSlide(activeIndex - 1));
    nextButton?.addEventListener('click', () => setActiveSlide(activeIndex + 1));

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            setActiveSlide(Number(dot.dataset.carouselDot));
        });
    });

    viewport.addEventListener('pointerdown', (event) => {
        if (event.button !== 0 || event.target instanceof Element && event.target.closest('button')) {
            return;
        }

        pointer = {
            id: event.pointerId,
            startX: event.clientX,
            ...getMetrics(),
            moved: false,
        };
        track.classList.add('is-dragging');
    });

    addPageListener(window, 'pointermove', (event) => {
        if (!pointer && event.pointerType === 'mouse') {
            const moved = !lastHoverPoint
                || event.clientX !== lastHoverPoint.x
                || event.clientY !== lastHoverPoint.y;

            lastHoverPoint = { x: event.clientX, y: event.clientY };

            if (moved && viewport.contains(event.target)) {
                const slide = event.target instanceof Element
                    ? event.target.closest('[data-carousel-slide]')
                    : null;
                const slideIndex = slides.indexOf(slide);

                if (slideIndex >= 0 && slideIndex !== activeIndex) {
                    setActiveSlide(slideIndex);
                }
            }
        }

        if (!pointer || pointer.id !== event.pointerId) {
            return;
        }

        const delta = event.clientX - pointer.startX;
        pointer.moved ||= Math.abs(delta) > 2;

        if (pointer.moved) {
            const stride = pointer.slideWidth + pointer.gap;
            track.style.setProperty(
                '--carousel-offset',
                `${-(activeIndex * stride) + delta}px`,
            );
        }
    });

    const finishPointer = (event) => {
        if (!pointer || pointer.id !== event.pointerId) {
            return;
        }

        const delta = event.clientX - pointer.startX;
        const { moved, slideWidth, gap } = pointer;
        pointer = null;
        track.classList.remove('is-dragging');

        if (moved) {
            suppressClickUntil = Date.now() + 350;

            if (Math.abs(delta) > (slideWidth + gap) * 0.18) {
                const steps = Math.max(1, Math.round(Math.abs(delta) / (slideWidth + gap)));
                setActiveSlide(activeIndex + (delta < 0 ? steps : -steps));
            } else {
                updatePosition();
            }
        }
    };

    addPageListener(window, 'pointerup', finishPointer);
    addPageListener(window, 'pointercancel', (event) => {
        if (!pointer || pointer.id !== event.pointerId) {
            return;
        }

        if (pointer.moved) {
            suppressClickUntil = Date.now() + 350;
        }

        pointer = null;
        track.classList.remove('is-dragging');
        updatePosition();
    });

    addPageListener(document, 'click', (event) => {
        if (Date.now() < suppressClickUntil) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    }, true);

    if ('ResizeObserver' in window) {
        new ResizeObserver(updatePosition).observe(viewport);
    } else {
        addPageListener(window, 'resize', updatePosition, { passive: true });
    }

    setActiveSlide(activeIndex);
});

document.querySelectorAll('[data-artisan-carousel]').forEach((carousel) => {
    const viewport = carousel.querySelector('[data-artisan-viewport]');
    const cards = Array.from(carousel.querySelectorAll('[data-artisan-card]'));
    const dots = Array.from(carousel.querySelectorAll('[data-artisan-dot]'));
    const previousButton = carousel.querySelector('[data-artisan-prev]');
    const nextButton = carousel.querySelector('[data-artisan-next]');

    if (!(viewport instanceof HTMLElement) || cards.length === 0) {
        return;
    }

    let activeIndex = 0;
    let scrollFrame = 0;

    const setActiveCard = (index, shouldScroll = true) => {
        activeIndex = (index + cards.length) % cards.length;

        cards.forEach((card, cardIndex) => {
            const isActive = cardIndex === activeIndex;

            card.classList.toggle('is-active', isActive);
            card.setAttribute('aria-current', isActive ? 'true' : 'false');
        });

        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === activeIndex;

            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-pressed', String(isActive));
        });

        if (shouldScroll) {
            const left = cards[activeIndex].offsetLeft - cards[0].offsetLeft;

            if (reduceMotion) {
                viewport.scrollLeft = left;
            } else {
                viewport.scrollTo({ left, behavior: 'smooth' });
            }
        }
    };

    previousButton?.addEventListener('click', () => setActiveCard(activeIndex - 1));
    nextButton?.addEventListener('click', () => setActiveCard(activeIndex + 1));

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => setActiveCard(index));
    });

    viewport.addEventListener('scroll', () => {
        if (scrollFrame) {
            window.cancelAnimationFrame(scrollFrame);
        }

        scrollFrame = window.requestAnimationFrame(() => {
            const viewportCenter = viewport.scrollLeft + viewport.clientWidth / 2;
            let nearestIndex = 0;
            let nearestDistance = Number.POSITIVE_INFINITY;

            cards.forEach((card, index) => {
                const cardCenter = card.offsetLeft - cards[0].offsetLeft + card.offsetWidth / 2;
                const distance = Math.abs(cardCenter - viewportCenter);

                if (distance < nearestDistance) {
                    nearestIndex = index;
                    nearestDistance = distance;
                }
            });

            setActiveCard(nearestIndex, false);
        }, { passive: true });
    });

    setActiveCard(0, false);
});

document.querySelectorAll('[data-seller-carousel]').forEach((carousel) => {
    const viewport = carousel.querySelector('[data-seller-product-viewport]');
    const cards = Array.from(carousel.querySelectorAll('[data-seller-product-card]'));
    const dots = Array.from(carousel.querySelectorAll('[data-seller-dot]'));
    const previousButton = carousel.querySelector('[data-seller-prev]');
    const nextButton = carousel.querySelector('[data-seller-next]');

    if (!(viewport instanceof HTMLElement) || cards.length < 2 || dots.length === 0) {
        return;
    }

    let activePage = 0;
    let visibleCards = 1;
    let pageCount = 1;
    let scrollFrame = 0;
    let pointer = null;
    let suppressClickUntil = 0;

    const measurePages = () => {
        const gap = Number.parseFloat(window.getComputedStyle(
            carousel.querySelector('[data-seller-product-track]'),
        ).columnGap) || 0;
        const cardWidth = cards[0].getBoundingClientRect().width;

        visibleCards = Math.max(1, Math.floor((viewport.clientWidth + gap) / (cardWidth + gap)));
        pageCount = Math.ceil(cards.length / visibleCards);
        activePage = Math.min(activePage, pageCount - 1);
        dots.forEach((dot, index) => {
            dot.hidden = index >= pageCount;
        });
        setActivePage(activePage, false);
    };

    const setActivePage = (page, shouldScroll = true) => {
        activePage = (page + pageCount) % pageCount;
        dots.forEach((dot, index) => {
            const isActive = index === activePage;

            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-pressed', String(isActive));
        });

        if (shouldScroll) {
            const card = cards[activePage * visibleCards];

            if (card) {
                const left = card.offsetLeft - cards[0].offsetLeft;

                if (reduceMotion) {
                    viewport.scrollLeft = left;
                } else {
                    viewport.scrollTo({ left, behavior: 'smooth' });
                }
            }
        }
    };

    previousButton?.addEventListener('click', () => setActivePage(activePage - 1));
    nextButton?.addEventListener('click', () => setActivePage(activePage + 1));

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            if (!dot.hidden) {
                setActivePage(index);
            }
        });
    });

    viewport.addEventListener('scroll', () => {
        if (scrollFrame) {
            window.cancelAnimationFrame(scrollFrame);
        }

        scrollFrame = window.requestAnimationFrame(() => {
            const viewportCenter = viewport.scrollLeft + viewport.clientWidth / 2;
            let nearestIndex = 0;
            let nearestDistance = Number.POSITIVE_INFINITY;

            cards.forEach((card, index) => {
                const cardCenter = card.offsetLeft - cards[0].offsetLeft + card.offsetWidth / 2;
                const distance = Math.abs(cardCenter - viewportCenter);

                if (distance < nearestDistance) {
                    nearestIndex = index;
                    nearestDistance = distance;
                }
            });

            setActivePage(Math.floor(nearestIndex / visibleCards), false);
        }, { passive: true });
    });

    viewport.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'mouse' || event.button !== 0 || event.target instanceof Element && event.target.closest('button')) {
            return;
        }

        pointer = {
            id: event.pointerId,
            startX: event.clientX,
            startScrollLeft: viewport.scrollLeft,
            moved: false,
        };
        viewport.setPointerCapture(event.pointerId);
    });

    viewport.addEventListener('pointermove', (event) => {
        if (!pointer || pointer.id !== event.pointerId) {
            return;
        }

        const delta = event.clientX - pointer.startX;
        pointer.moved ||= Math.abs(delta) > 4;

        if (pointer.moved) {
            viewport.classList.add('is-dragging');
            viewport.scrollLeft = pointer.startScrollLeft - delta;
            event.preventDefault();
        }
    });

    const finishDrag = (event) => {
        if (!pointer || pointer.id !== event.pointerId) {
            return;
        }

        if (pointer.moved) {
            suppressClickUntil = Date.now() + 350;
        }

        pointer = null;
        viewport.classList.remove('is-dragging');
    };

    viewport.addEventListener('pointerup', finishDrag);
    viewport.addEventListener('pointercancel', finishDrag);
    viewport.addEventListener('click', (event) => {
        if (Date.now() < suppressClickUntil && event.target instanceof Element && event.target.closest('a')) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    }, true);

    if ('ResizeObserver' in window) {
        new ResizeObserver(measurePages).observe(viewport);
    } else {
        addPageListener(window, 'resize', measurePages, { passive: true });
    }

    measurePages();
});

if (siteHeader?.classList.contains('home-header')) {
    const updateHeader = () => {
        siteHeader.classList.toggle('is-scrolled', window.scrollY > 24);
    };

    addPageListener(window, 'scroll', updateHeader, { passive: true });
    updateHeader();
}

const hero = document.querySelector('.heritage-hero');
const heroParticles = hero?.querySelector('[data-hero-particles]');
const heroParallax = hero?.querySelector('[data-hero-parallax]');
const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

if (!reduceMotion && heroParticles) {
    const particles = document.createDocumentFragment();

    for (let index = 0; index < 26; index += 1) {
        const particle = document.createElement('span');
        const duration = 6 + Math.random() * 6;
        const size = 2 + Math.random() * 2;

        particle.className = 'absolute bottom-[-4px] rounded-full bg-gold blur-[1px] motion-safe:animate-float-up';
        particle.style.left = `${Math.random() * 100}%`;
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.setProperty('--particle-duration', `${duration}s`);
        particle.style.setProperty('--particle-delay', `${-Math.random() * duration}s`);
        particle.style.setProperty('--particle-opacity', `${0.2 + Math.random() * 0.4}`);
        particles.appendChild(particle);
    }

    heroParticles.appendChild(particles);
}

if (!reduceMotion && hasFinePointer && hero instanceof HTMLElement && heroParallax instanceof HTMLElement) {
    let pointerFrame = 0;

    hero.addEventListener('pointermove', (event) => {
        if (pointerFrame) {
            window.cancelAnimationFrame(pointerFrame);
        }

        pointerFrame = window.requestAnimationFrame(() => {
            const bounds = hero.getBoundingClientRect();
            const horizontal = (event.clientX - bounds.left) / bounds.width - 0.5;
            const vertical = (event.clientY - bounds.top) / bounds.height - 0.5;

            heroParallax.style.transform = `translate3d(${(-horizontal * 14).toFixed(1)}px, ${(-vertical * 14).toFixed(1)}px, 0)`;
            pointerFrame = 0;
        });
    });

    hero.addEventListener('pointerleave', () => {
        if (pointerFrame) {
            window.cancelAnimationFrame(pointerFrame);
            pointerFrame = 0;
        }

        heroParallax.style.transform = 'translate3d(0, 0, 0)';
    });
}

const updateCollectionMenuHeaderState = () => {
    siteHeader?.classList.toggle(
        'has-open-nav-dropdown',
        Boolean(document.querySelector('.collection-toggle[aria-expanded="true"]')),
    );
};

const collectionCloseTimers = new WeakMap();

const closeCollectionMenus = () => {
    document.querySelectorAll('.collection-toggle[aria-expanded="true"]').forEach((toggle) => {
        const panel = document.getElementById(toggle.getAttribute('aria-controls'));

        toggle.setAttribute('aria-expanded', 'false');
        delete toggle.dataset.pinned;
        if (panel) {
            panel.classList.remove('is-open');
            panel.classList.add('is-closing');

            const previousTimer = collectionCloseTimers.get(panel);
            if (previousTimer) {
                window.clearTimeout(previousTimer);
            }

            collectionCloseTimers.set(panel, window.setTimeout(() => {
                if (toggle.getAttribute('aria-expanded') !== 'true') {
                    panel.hidden = true;
                    panel.classList.remove('is-closing');
                }
            }, reduceMotion ? 0 : 320));
        }
    });

    updateCollectionMenuHeaderState();
};

const openCollectionMenu = (toggle, pinned = false) => {
    const panel = document.getElementById(toggle.getAttribute('aria-controls'));

    if (!panel) {
        return;
    }

    closeCollectionMenus();

    const previousTimer = collectionCloseTimers.get(panel);
    if (previousTimer) {
        window.clearTimeout(previousTimer);
    }

    panel.hidden = false;
    panel.classList.remove('is-closing', 'is-open');
    toggle.setAttribute('aria-expanded', 'true');
    if (pinned) {
        toggle.dataset.pinned = 'true';
    } else {
        delete toggle.dataset.pinned;
    }

    window.requestAnimationFrame(() => {
        if (toggle.getAttribute('aria-expanded') === 'true') {
            panel.classList.add('is-open');
        }
    });

    updateCollectionMenuHeaderState();
};

addPageListener(document, 'click', (event) => {
    const target = event.target;
    const toggle = target instanceof Element ? target.closest('.collection-toggle') : null;

    if (toggle) {
        if (toggle.getAttribute('aria-expanded') === 'true' && toggle.dataset.pinned === 'true') {
            closeCollectionMenus();
        } else if (toggle.getAttribute('aria-expanded') === 'true') {
            toggle.dataset.pinned = 'true';
        } else {
            openCollectionMenu(toggle, true);
        }

        return;
    }

    if (target instanceof Element && target.closest('.collection-menu-link')) {
        closeCollectionMenus();
        return;
    }

    if (!(target instanceof Element) || !target.closest('.desktop-collection-panel')) {
        closeCollectionMenus();
    }
});

document.querySelectorAll('[data-collection-menu]').forEach((menu) => {
    const toggle = menu.querySelector('.collection-toggle');
    const panel = toggle ? document.getElementById(toggle.getAttribute('aria-controls')) : null;

    menu.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'touch' || !toggle || !panel || toggle.dataset.pinned === 'true') {
            return;
        }

        if (toggle.getAttribute('aria-expanded') !== 'true') {
            openCollectionMenu(toggle);
        }
    });

    menu.addEventListener('pointerleave', () => {
        if (toggle?.dataset.pinned !== 'true' && !menu.contains(document.activeElement)) {
            closeCollectionMenus();
        }
    });
});

addPageListener(document, 'keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    const openToggle = document.querySelector('.collection-toggle[aria-expanded="true"]');

    if (openToggle) {
        closeCollectionMenus();
        openToggle.focus();
    }
});

if (!reduceMotion && 'IntersectionObserver' in window) {
    document.querySelectorAll('main section:not([data-reveal-skip]), main article:not([data-reveal-skip]):not([data-animate-load]), main h1:not([data-animate-load]), main h2:not([data-animate-load])').forEach((element) => {
        if (!element.dataset.reveal) {
            element.dataset.reveal = 'up';
        }
    });

    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        const staggerStep = Number(group.dataset.revealStaggerMs) || 70;

        Array.from(group.children).forEach((element, index) => {
            if (!element.dataset.reveal) {
                element.dataset.reveal = 'up';
            }
            element.style.setProperty('--reveal-delay', `${Math.min(index * staggerStep, 500)}ms`);
        });
    });

    document.documentElement.classList.add('has-scroll-reveal');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            target.classList.toggle('is-revealed', isIntersecting);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -6% 0px',
    });

    document.querySelectorAll('[data-reveal]').forEach((element) => revealObserver.observe(element));

    const parallaxElements = document.querySelectorAll('[data-parallax]');

    if (parallaxElements.length > 0) {
        let animationFrame = 0;

        const updateParallax = () => {
            animationFrame = 0;
            const viewportHeight = window.innerHeight;

            parallaxElements.forEach((element) => {
                const { top, height } = element.getBoundingClientRect();
                const progress = (viewportHeight - top) / (viewportHeight + height);
                const offset = Math.max(-6, Math.min(6, (progress - 0.5) * 12));

                element.style.setProperty('--parallax-y', `${offset.toFixed(2)}px`);
            });
        };

        const scheduleParallaxUpdate = () => {
            if (animationFrame === 0) {
                animationFrame = window.requestAnimationFrame(updateParallax);
            }
        };

        addPageListener(window, 'scroll', scheduleParallaxUpdate, { passive: true });
        addPageListener(window, 'resize', scheduleParallaxUpdate, { passive: true });
        updateParallax();
    }
}

const updatePromoCountdowns = () => {
    document.querySelectorAll('[data-promo-countdown]').forEach((countdown) => {
        const remaining = Date.parse(countdown.dataset.endsAt) - Date.now();
        const timeLeft = Math.max(0, remaining);
        const values = {
            days: Math.floor(timeLeft / 86400000),
            hours: Math.floor((timeLeft % 86400000) / 3600000),
            minutes: Math.floor((timeLeft % 3600000) / 60000),
            seconds: Math.floor((timeLeft % 60000) / 1000),
        };

        Object.entries(values).forEach(([unit, value]) => {
            const output = countdown.querySelector(`[data-countdown-${unit}]`);
            if (output) {
                output.textContent = String(value).padStart(2, '0');
            }
        });

        if (remaining <= 0) {
            const block = countdown.closest('[data-promo-block]');
            const badge = block?.querySelector('[data-promo-badge]');

            if (badge) {
                badge.textContent = uiText.promoEnded;
            }

            block?.querySelectorAll('[data-promo-add]').forEach((button) => {
                button.disabled = true;
                button.textContent = uiText.promoEnded;
            });
        }
    });
};

const updatePromoProgress = (progressBar) => {
    const progress = Number(progressBar.dataset.progress);
    progressBar.style.width = `${Math.max(0, Math.min(100, progress))}%`;
};

updatePromoCountdowns();
if (document.querySelector('[data-promo-countdown]')) {
    window.setInterval(updatePromoCountdowns, 1000);
}

const promoProgressBars = document.querySelectorAll('[data-promo-progress]');
if (reduceMotion || !('IntersectionObserver' in window)) {
    promoProgressBars.forEach(updatePromoProgress);
} else {
    const promoProgressObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(({ target, isIntersecting }) => {
            if (isIntersecting) {
                updatePromoProgress(target);
                observer.unobserve(target);
            }
        });
    }, { threshold: 0.4 });

    promoProgressBars.forEach((progressBar) => promoProgressObserver.observe(progressBar));
}

const confirmationDialog = document.querySelector('[data-confirmation-dialog]');
const confirmationMessage = confirmationDialog?.querySelector('[data-confirmation-message]');
const confirmationCancel = confirmationDialog?.querySelector('[data-confirmation-cancel]');
const confirmationAccept = confirmationDialog?.querySelector('[data-confirmation-accept]');
let pendingConfirmationForm = null;
let pendingConfirmationSubmitter = null;

const closeConfirmationDialog = () => {
    if (confirmationDialog instanceof HTMLDialogElement && confirmationDialog.open) {
        confirmationDialog.close();
    }

    pendingConfirmationForm = null;
    pendingConfirmationSubmitter = null;
};

confirmationCancel?.addEventListener('click', closeConfirmationDialog);
confirmationDialog?.addEventListener('cancel', () => {
    pendingConfirmationForm = null;
    pendingConfirmationSubmitter = null;
});

confirmationAccept?.addEventListener('click', () => {
    if (!(pendingConfirmationForm instanceof HTMLFormElement)) {
        closeConfirmationDialog();
        return;
    }

    const form = pendingConfirmationForm;
    const submitter = pendingConfirmationSubmitter;
    if (!form.reportValidity()) {
        closeConfirmationDialog();
        return;
    }

    form.dataset.confirmed = 'true';
    closeConfirmationDialog();

    if (typeof form.requestSubmit === 'function') {
        form.requestSubmit(submitter instanceof HTMLElement ? submitter : undefined);
    } else {
        form.submit();
    }
});

addPageListener(document, 'submit', (event) => {
    if (event.defaultPrevented || !(event.target instanceof HTMLFormElement)) {
        return;
    }

    const form = event.target;
    if (form.dataset.imageUploading === 'true') {
        event.preventDefault();
        const status = form.querySelector('[data-product-image-upload-status]');
        if (status instanceof HTMLElement) {
            status.textContent = 'Tunggu sampai unggahan foto selesai sebelum menyimpan perubahan.';
        }
        return;
    }

    const confirmationText = form.dataset.confirm;
    if (
        confirmationText
        && form.dataset.confirmed !== 'true'
        && confirmationDialog instanceof HTMLDialogElement
        && confirmationMessage instanceof HTMLElement
    ) {
        event.preventDefault();
        pendingConfirmationForm = form;
        pendingConfirmationSubmitter = event.submitter;
        confirmationMessage.textContent = confirmationText;
        confirmationDialog.showModal();
        return;
    }

    const submitter = event.submitter instanceof HTMLButtonElement || event.submitter instanceof HTMLInputElement
        ? event.submitter
        : form.querySelector('button[type="submit"], input[type="submit"], button:not([type])');
    if (!(submitter instanceof HTMLButtonElement) && !(submitter instanceof HTMLInputElement)) {
        return;
    }

    submitter.disabled = true;
    submitter.setAttribute('aria-busy', 'true');
    const loadingText = form.dataset.loadingText || document.body.dataset.loadingText || 'Processing...';

    if (submitter instanceof HTMLButtonElement) {
        const spinner = document.createElement('span');
        spinner.className = 'inline-block h-4 w-4 animate-spin rounded-full border-2 border-current border-r-transparent';
        spinner.setAttribute('aria-hidden', 'true');
        const label = document.createElement('span');
        label.textContent = loadingText;
        submitter.replaceChildren(spinner, label);
    } else {
        submitter.value = loadingText;
    }
}, true);

document.querySelectorAll('[data-promo-block]').forEach((promo) => {
    const filters = Array.from(promo.querySelectorAll('[data-promo-filter]'));
    const products = Array.from(promo.querySelectorAll('[data-promo-product]'));
    const placeholders = Array.from(promo.querySelectorAll('[data-promo-placeholder]'));
    const emptyState = promo.querySelector('[data-promo-filter-empty]');
    const slides = Array.from(promo.querySelectorAll('[data-promo-slide]'));
    let activeSlide = 0;

    const setPromoSlide = (index, shouldScroll = true) => {
        activeSlide = (index + slides.length) % slides.length;
        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === activeSlide;

            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-pressed', String(isActive));
        });

        const visibleCards = [...products.filter((product) => !product.hidden), ...placeholders];
        promo.querySelectorAll('[data-promo-slide-item]').forEach((card) => {
            card.classList.remove('is-active');
            card.removeAttribute('aria-current');
        });

        if (visibleCards.length === 0) {
            return;
        }

        const card = visibleCards[Math.min(activeSlide, visibleCards.length - 1)];
        card.classList.add('is-active');
        card.setAttribute('aria-current', 'true');

        if (shouldScroll) {
            card.scrollIntoView({
                behavior: reduceMotion ? 'auto' : 'smooth',
                block: 'nearest',
                inline: 'nearest',
            });
        }
    };

    const setPromoFilter = (filter) => {
        filters.forEach((button) => {
            const isActive = button.dataset.promoFilter === filter;

            button.classList.toggle('is-active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        let visibleCount = 0;
        products.forEach((product) => {
            const matches = filter === 'all' || product.dataset.promoSearch.includes(filter);

            product.hidden = !matches;
            visibleCount += Number(matches);
        });

        if (emptyState) {
            emptyState.hidden = filter === 'all' || visibleCount > 0;
        }

        setPromoSlide(0, false);
    };

    filters.forEach((button) => {
        button.addEventListener('click', () => setPromoFilter(button.dataset.promoFilter));
    });

    slides.forEach((slide, index) => {
        slide.addEventListener('click', () => setPromoSlide(index));
    });

    promo.querySelectorAll('[data-promo-favorite]').forEach((button) => {
        button.addEventListener('click', () => {
            const isFavorite = button.getAttribute('aria-pressed') !== 'true';
            const productName = button.dataset.promoProductName;

            button.classList.toggle('is-favorite', isFavorite);
            button.setAttribute('aria-pressed', String(isFavorite));
            button.setAttribute(
                'aria-label',
                (isFavorite ? uiText.removeFromFavorites : uiText.addToFavorites).replace(':product', productName),
            );
        });
    });

    promo.querySelectorAll('[data-promo-notify]').forEach((button) => {
        button.addEventListener('click', () => {
            const isSaved = button.getAttribute('aria-pressed') !== 'true';
            const label = button.querySelector('span');

            button.classList.toggle('is-saved', isSaved);
            button.setAttribute('aria-pressed', String(isSaved));

            if (label) {
                label.textContent = isSaved ? uiText.markedOnThisPage : uiText.notifyMe;
            }

            button.title = isSaved
                ? uiText.notificationNotSentNote
                : '';
        });
    });

    setPromoSlide(0, false);
});

const cartItemCheckboxes = Array.from(document.querySelectorAll('[data-cart-item-checkbox]'));
const cartSelectAll = document.querySelector('[data-cart-select-all]');
const cartDeleteSelected = document.querySelector('[data-cart-delete-selected]');
const cartSelectedCount = document.querySelector('[data-cart-selected-count]');

const updateCartSelection = () => {
    const selected = cartItemCheckboxes.filter((checkbox) => checkbox.checked).length;

    if (cartSelectAll instanceof HTMLInputElement) {
        cartSelectAll.checked = cartItemCheckboxes.length > 0 && selected === cartItemCheckboxes.length;
        cartSelectAll.indeterminate = selected > 0 && selected < cartItemCheckboxes.length;
    }

    if (cartDeleteSelected instanceof HTMLButtonElement) {
        cartDeleteSelected.disabled = selected === 0;
    }

    if (cartSelectedCount) {
        cartSelectedCount.textContent = selected > 0
            ? uiText.selectedForRemovalCount.replace(':count', String(selected))
            : '';
    }
};

cartSelectAll?.addEventListener('change', () => {
    if (!(cartSelectAll instanceof HTMLInputElement)) {
        return;
    }

    cartItemCheckboxes.forEach((checkbox) => {
        checkbox.checked = cartSelectAll.checked;
    });
    updateCartSelection();
});

cartItemCheckboxes.forEach((checkbox) => checkbox.addEventListener('change', updateCartSelection));
updateCartSelection();

document.querySelectorAll('[data-quantity-step]').forEach((button) => {
    button.addEventListener('click', () => {
        const form = button.closest('[data-cart-quantity-form]');
        const input = form?.querySelector('input[name="quantity"]');

        if (!(form instanceof HTMLFormElement) || !(input instanceof HTMLInputElement)) {
            return;
        }

        const minimum = Number.parseInt(input.min, 10) || 1;
        const parsedMaximum = Number.parseInt(input.max, 10);
        const maximum = Number.isNaN(parsedMaximum) ? Number.MAX_SAFE_INTEGER : Math.max(minimum, parsedMaximum);
        const parsedCurrent = Number.parseInt(input.value, 10);
        const current = Number.isNaN(parsedCurrent) ? minimum : parsedCurrent;
        const step = Number.parseInt(button.dataset.quantityStep, 10);
        const next = Math.min(maximum, Math.max(minimum, current + step));

        if (next !== current) {
            input.value = String(next);
            form.requestSubmit();
        }
    });
});

document.querySelector('[data-cart-delete-selected]')?.addEventListener('click', (event) => {
    if (cartItemCheckboxes.every((checkbox) => !checkbox.checked)) {
        event.preventDefault();
        return;
    }

    if (!window.confirm('Hapus produk yang dipilih dari keranjang?')) {
        event.preventDefault();
    }
});

document.querySelectorAll('[data-cart-clear-form], [data-cart-remove-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const message = form.matches('[data-cart-clear-form]')
            ? 'Hapus semua produk dari keranjang?'
            : 'Hapus produk ini dari keranjang?';

        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});

const checkoutForm = document.querySelector('[data-checkout-form]');
const checkoutSubmitButton = checkoutForm?.querySelector('[data-checkout-submit]');
if (checkoutForm) {
    const subtotal = Number(checkoutForm.dataset.cartSubtotal || 0);
    const shippingTotalElement = checkoutForm.querySelector('[data-checkout-shipping-total]');
    const shippingGroups = [...checkoutForm.querySelectorAll('[data-seller-shipping]')];

    const formatRupiah = (amount) => {
        const rupiah = `Rp ${new Intl.NumberFormat('id-ID').format(amount)}`;
        if (checkoutForm.dataset.displayCurrency !== 'USD') return rupiah;

        const exchangeRate = Number(checkoutForm.dataset.usdIdr);
        if (!Number.isFinite(exchangeRate) || exchangeRate <= 0) {
            throw new Error('The configured USD/IDR exchange rate must be greater than zero.');
        }

        const usd = new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }).format(amount / exchangeRate);

        return `${rupiah} (~$${usd})`;
    };

    const updateShippingPreview = () => {
        let shippingTotal = 0;
        shippingGroups.forEach((group) => {
            const selected = group.querySelector('[data-shipping-choice]:checked');
            const courierWrap = group.querySelector('[data-courier-wrap]');
            const courier = group.querySelector('[data-courier-select]');
            if (!selected) return;

            const requiresCourier = selected.dataset.requiresCourier === 'true';
            const fee = group.dataset.freeShipping === 'true' || selected.value === 'pickup'
                ? 0
                : Number(selected.dataset.fee || 0);
            shippingTotal += fee;
            if (courierWrap) courierWrap.hidden = !requiresCourier;
            if (courier instanceof HTMLSelectElement) courier.required = requiresCourier;
        });

        if (shippingTotalElement) shippingTotalElement.textContent = formatRupiah(shippingTotal);
        checkoutForm.querySelectorAll('[data-checkout-total]').forEach((element) => {
            element.textContent = formatRupiah(subtotal + shippingTotal);
        });
    };

    checkoutForm.addEventListener('change', (event) => {
        if (event.target instanceof HTMLInputElement && event.target.matches('[data-shipping-choice]')) {
            updateShippingPreview();
        }
    });
    updateShippingPreview();
}

const savedAddressSelect = checkoutForm?.querySelector('[data-saved-address-select]');
if (savedAddressSelect instanceof HTMLSelectElement) {
    const shippingAddressInput = checkoutForm.querySelector('#shipping_address');
    const whatsappInput = checkoutForm.querySelector('#buyer_whatsapp');
    const nameInput = checkoutForm.querySelector('#buyer_name');
    const provinceInput = checkoutForm.querySelector('#shipping_province');
    const cityInput = checkoutForm.querySelector('#shipping_city');
    const postalInput = checkoutForm.querySelector('#shipping_postal_code');

    const applySavedAddress = () => {
        const option = savedAddressSelect.selectedOptions[0];
        if (!option?.value) return;

        if (shippingAddressInput instanceof HTMLTextAreaElement) {
            shippingAddressInput.value = option.dataset.line || '';
        }
        if (whatsappInput instanceof HTMLInputElement && option.dataset.phone) {
            whatsappInput.value = option.dataset.phone;
        }
        if (nameInput instanceof HTMLInputElement && option.dataset.recipient) nameInput.value = option.dataset.recipient;
        if (provinceInput instanceof HTMLInputElement && option.dataset.province) provinceInput.value = option.dataset.province;
        if (cityInput instanceof HTMLInputElement && option.dataset.city) cityInput.value = option.dataset.city;
        if (postalInput instanceof HTMLInputElement && option.dataset.postal) postalInput.value = option.dataset.postal;
    };

    savedAddressSelect.addEventListener('change', applySavedAddress);
}

checkoutForm?.addEventListener('submit', (event) => {
    if (checkoutForm.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }

    checkoutForm.dataset.submitting = 'true';
    if (checkoutSubmitButton instanceof HTMLButtonElement) {
        checkoutSubmitButton.disabled = true;
        const label = checkoutSubmitButton.querySelector('[data-checkout-submit-label]');
        if (label) {
            label.textContent = 'Memproses pesanan…';
        }
        checkoutSubmitButton.querySelector('[data-checkout-spinner]')?.classList.remove('hidden');
    }
});

document.querySelectorAll('[data-copy-value]').forEach((button) => {
    button.addEventListener('click', async () => {
        const value = button.dataset.copyValue;
        if (!value) return;

        try {
            await navigator.clipboard.writeText(value);
            button.textContent = 'Tersalin';
        } catch {
            button.textContent = 'Gagal menyalin';
        }
    });
});
}
