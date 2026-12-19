<script>
(() => {
    const root = document.documentElement;
    const preference = ['light', 'dark', 'system'].includes(root.dataset.theme)
        ? root.dataset.theme
        : 'light';
    const dark = preference === 'dark'
        || (preference === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
    root.classList.toggle('dark', dark);
    root.style.colorScheme = dark ? 'dark' : 'light';

    const themeColor = document.querySelector('meta[name="theme-color"]');
    if (themeColor) themeColor.content = dark ? '#10100E' : '#F6F1E8';
})();
</script>
