@props(['category', 'image', 'label' => null])
<a href="{{ route('categories.show', $category) }}" data-category-card data-reveal="zoom" class="group mx-auto block w-full max-w-[17rem] text-center transition duration-300 hover:-translate-y-1 min-[1200px]:min-w-0 min-[1200px]:flex-1">
    <div class="relative overflow-hidden rounded-t-[999px] bg-surface-soft shadow-sm transition duration-500 group-hover:shadow-xl group-hover:shadow-navy-900/15">
        <img src="{{ asset($image) }}" alt="{{ $label ?? $category->name }}" class="aspect-[.86/1] w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
        <span class="absolute inset-0 bg-gradient-to-t from-navy-950/75 via-navy-950/10 to-transparent opacity-85 transition-opacity group-hover:opacity-100"></span>
        <span class="absolute inset-x-2 bottom-4 px-2 font-display text-sm font-semibold leading-5 text-white sm:bottom-5 sm:text-base xl:text-lg">{{ $label ?? $category->name }}</span>
    </div>
</a>
