<?php

it('uses semantic tokens for the palette and reusable form and surface components', function () {
    $tailwind = file_get_contents(base_path('tailwind.config.js'));
    $css = file_get_contents(base_path('resources/css/app.css'));

    expect($tailwind)
        ->toContain("darkMode: 'class'")
        ->toContain("'surface-raised': 'rgb(var(--color-surface-raised) / <alpha-value>)'")
        ->toContain("'border-subtle': 'rgb(var(--color-border-subtle) / <alpha-value>)'")
        ->toContain("'ink-muted': 'rgb(var(--color-ink-muted) / <alpha-value>)'")
        ->toContain("'accent-gold': 'rgb(var(--color-accent-gold) / <alpha-value>)'")
        ->and($css)->toContain('html.dark')
        ->toContain('--color-surface:')
        ->toContain('.field { @apply')
        ->toContain('.card { @apply')
        ->toContain('@media print');
});

it('keeps theme initialization out of public and authentication layouts', function () {
    foreach (['guest', 'login'] as $layout) {
        $content = file_get_contents(base_path("resources/views/layouts/{$layout}.blade.php"));
        expect($content)
            ->not->toContain('theme-init')
            ->not->toContain('theme-switcher')
            ->not->toContain('theme.js');
    }

    $intro = file_get_contents(base_path('resources/views/intro.blade.php'));
    expect($intro)
        ->not->toContain('theme-init')
        ->not->toContain('theme-switcher');

    $modal = file_get_contents(base_path('resources/views/components/modal.blade.php'));
    expect($modal)->not->toContain('bg-surface-muted0');
});

it('uses semantic neutral utilities in authenticated application views', function () {
    $roots = ['admin', 'seller', 'profile', 'orders', 'addresses', 'wishlists', 'products'];
    $patterns = [
        '/\bbg-white\b/',
        '/\b(?:text|border|bg|divide)-stone-\d+(?:\/\d+)?\b/',
        '/\b(?:text|border|bg)-gray-\d+(?:\/\d+)?\b/',
        '/\btext-maroon-(?:800|900|950)\b/',
    ];
    $violations = [];

    foreach ($roots as $root) {
        $path = base_path("resources/views/{$root}");
        if (! is_dir($path)) {
            $path = base_path("resources/views/{$root}.blade.php");
        }
        if (! file_exists($path)) {
            continue;
        }

        $files = is_dir($path)
            ? new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path))
            : [$path];

        foreach ($files as $file) {
            $filePath = $file instanceof SplFileInfo ? $file->getPathname() : $file;
            if (! is_file($filePath) || pathinfo($filePath, PATHINFO_EXTENSION) !== 'php') {
                continue;
            }
            if (in_array(basename($filePath), ['track.blade.php', 'invoice.blade.php'], true)) {
                continue;
            }

            $content = file_get_contents($filePath);
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $content)) {
                    $violations[] = str_replace(base_path().'/', '', $filePath);
                    break;
                }
            }
        }
    }

    expect($violations)->toBe([]);
});
