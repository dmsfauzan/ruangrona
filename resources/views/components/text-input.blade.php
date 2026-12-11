@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-lg border-gray-300 text-sm shadow-sm placeholder:text-gray-400 focus:border-primary-500 focus:ring-primary-500']) }}>
