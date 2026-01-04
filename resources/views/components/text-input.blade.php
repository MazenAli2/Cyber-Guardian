@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-gray-800 border-gray-700 text-white focus:border-secondary focus:ring-secondary rounded-lg shadow-sm placeholder-gray-500']) }}>
