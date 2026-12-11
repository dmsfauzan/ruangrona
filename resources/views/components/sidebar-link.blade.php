@props(['href', 'active' => false])

<a href="{{ $href }}" {{
    $attributes->merge([
        'class' => 'group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition '
            .($active ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'),
    ])
}}>
    @isset($icon)
        <span class="shrink-0 {{ $active ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}">
            {{ $icon }}
        </span>
    @endisset
    <span>{{ $slot }}</span>
</a>
