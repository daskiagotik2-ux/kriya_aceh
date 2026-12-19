const validPreferences = new Set(['light', 'dark', 'system']);
const root = document.documentElement;
const systemPreference = window.matchMedia('(prefers-color-scheme: dark)');
const themeColorMeta = document.querySelector('meta[name="theme-color"]');
const updateUrl = themeColorMeta && document.querySelector('meta[name="theme-update-url"]')?.content;
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
let preference = validPreferences.has(root.dataset.theme) ? root.dataset.theme : 'light';
let saving = false;

function applyPreference(nextPreference) {
    const dark = nextPreference === 'dark'
        || (nextPreference === 'system' && systemPreference.matches);

    root.classList.toggle('dark', dark);
    root.style.colorScheme = dark ? 'dark' : 'light';
    root.dataset.theme = nextPreference;
    if (themeColorMeta) themeColorMeta.content = dark ? '#10100E' : '#F6F1E8';

    document.querySelectorAll('[data-theme-choice]').forEach((button) => {
        const selected = button.dataset.themeChoice === nextPreference;
        button.setAttribute('aria-pressed', String(selected));
    });
}

async function savePreference(nextPreference, button) {
    if (!validPreferences.has(nextPreference) || saving) return;

    const previousPreference = preference;
    const status = button.closest('[data-theme-switcher]')?.querySelector('[data-theme-status]');
    preference = nextPreference;
    saving = true;
    document.querySelectorAll('[data-theme-choice]').forEach((choice) => {
        choice.disabled = true;
    });
    if (status) status.textContent = '';
    applyPreference(nextPreference);

    try {
        const response = await fetch(updateUrl, {
            method: 'PATCH',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ theme: nextPreference }),
        });

        if (!response.ok) throw new Error(`Theme preference request failed (${response.status}).`);

        const result = await response.json();
        if (result.theme !== nextPreference) throw new Error('The saved theme did not match the selected theme.');
    } catch (error) {
        preference = previousPreference;
        applyPreference(previousPreference);
        if (status) status.textContent = button.closest('[data-theme-switcher]')?.dataset.saveError ?? '';
        console.error('Unable to save the theme preference.', error);
    } finally {
        saving = false;
        document.querySelectorAll('[data-theme-choice]').forEach((choice) => {
            choice.disabled = false;
        });
    }
}

document.querySelectorAll('[data-theme-choice]').forEach((button) => {
    button.addEventListener('click', () => savePreference(button.dataset.themeChoice, button));
});

systemPreference.addEventListener('change', () => {
    if (preference === 'system') applyPreference('system');
});

applyPreference(preference);
