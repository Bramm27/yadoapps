@props(['type' => 'success', 'message' => ''])

@php
$classes = [
    'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'error'   => 'bg-red-50 text-red-700 border-red-200',
    'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
    'info'    => 'bg-blue-50 text-blue-700 border-blue-200',
];
@endphp

<div class="mb-4 px-4 py-3 rounded-lg border text-sm {{ $classes[$type] ?? $classes['info'] }}"
     x-data="{ show: true }" x-show="show" x-transition>
    <div class="flex items-center justify-between">
        <span>{{ $message ?: $slot }}</span>
        <button @click="show = false" class="ml-4 opacity-60 hover:opacity-100">&times;</button>
    </div>
</div>
