@props(['name', 'title', 'content', 'footer', 'type' => 'warning'])

@php
    $colors = [
        'warning' => 'text-yellow-500 bg-yellow-500/10 border-yellow-500/20',
        'danger' => 'text-red-500 bg-red-500/10 border-red-500/20',
        'info' => 'text-blue-500 bg-blue-500/10 border-blue-500/20',
        'success' => 'text-green-500 bg-green-500/10 border-green-500/20',
    ][$type] ?? 'text-gray-500';

    $icon = match($type) {
        'danger' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />',
        'success' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
        default => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />', // Warning is same triangle
    };
@endphp

<x-modal :name="$name" maxWidth="md">
    <div class="px-6 py-6">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-12 h-12 rounded-full {{ $colors }} flex items-center justify-center border">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    {!! $icon !!}
                </svg>
            </div>
            <div class="mt-0.5">
                <h3 class="text-lg font-bold text-white mb-2">
                    {{ $title }}
                </h3>
                <div class="text-sm text-gray-400 leading-relaxed">
                    {{ $content }}
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-row-reverse justify-start gap-3 px-6 py-4 bg-gray-950/30 border-t border-gray-800 rounded-b-xl">
        {{ $footer }}
    </div>
</x-modal>
