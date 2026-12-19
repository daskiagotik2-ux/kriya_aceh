@props(['current' => null])
@php
    $routeName = request()->route()?->getName() ?? '';
    $crumbs = [['label' => __('ui.home'), 'url' => route('home')]];

    if (str_starts_with($routeName, 'admin.') && $routeName !== 'admin.dashboard') {
        $crumbs[] = ['label' => __('ui.admin_area'), 'url' => route('admin.dashboard')];
    } elseif (str_starts_with($routeName, 'seller.') && $routeName !== 'seller.dashboard') {
        $crumbs[] = ['label' => __('ui.seller_area'), 'url' => route('seller.dashboard')];
    } elseif (in_array($routeName, ['products.show', 'categories.show'], true)) {
        $crumbs[] = ['label' => __('ui.collections'), 'url' => route('products.index')];
    } elseif ($routeName === 'stories.show') {
        $crumbs[] = ['label' => __('ui.artisan_stories'), 'url' => route('stories.index')];
    } elseif ($routeName === 'sellers.show') {
        $crumbs[] = ['label' => __('ui.artisans'), 'url' => route('sellers.index')];
    } elseif (in_array($routeName, ['orders.show', 'orders.invoice', 'orders.invoice.pdf'], true)) {
        $crumbs[] = ['label' => __('ui.my_orders'), 'url' => auth()->check() ? route('orders.index') : route('orders.track')];
    }

    $currentLabel = strip_tags((string) $current);
    do {
        $decodedLabel = html_entity_decode($currentLabel, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $hasEncodedEntities = $decodedLabel !== $currentLabel;
        $currentLabel = $decodedLabel;
    } while ($hasEncodedEntities);
    $currentLabel = trim($currentLabel);
    if ($currentLabel === '') {
        $routeLabel = match (true) {
            str_starts_with($routeName, 'admin.') => __('ui.admin_area'),
            str_starts_with($routeName, 'seller.') => __('ui.seller_area'),
            $routeName === 'products.index' => __('ui.collections'),
            $routeName === 'sellers.index' => __('ui.artisans'),
            $routeName === 'stories.index' => __('ui.artisan_stories'),
            $routeName === 'orders.index' => __('ui.my_orders'),
            $routeName === 'cart.index' => __('ui.cart'),
            $routeName === 'checkout.index' => __('ui.checkout'),
            $routeName === 'wishlists.index' => __('ui.my_favorites'),
            $routeName === 'addresses.index' => __('ui.saved_addresses'),
            $routeName === 'products.history' => __('ui.view_history'),
            default => '',
        };
        $currentLabel = $routeLabel;
    }
@endphp
@if($routeName !== 'home' && ! in_array($routeName, ['cart.index', 'checkout.index', 'sellers.index'], true) && $currentLabel !== '')
    <nav class="mx-auto max-w-7xl px-4 pt-4 text-sm sm:px-6 lg:px-8" aria-label="{{ __('ui.breadcrumbs') }}">
        <ol class="flex flex-wrap items-center gap-2 text-ink-faint">
            @foreach($crumbs as $crumb)
                <li><a class="hover:text-brand" href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                <li aria-hidden="true">/</li>
            @endforeach
            <li class="font-medium text-ink-strong" aria-current="page">{{ $currentLabel }}</li>
        </ol>
    </nav>
@endif
