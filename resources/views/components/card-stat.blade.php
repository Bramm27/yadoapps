@props(['label' => '', 'value' => '0', 'color' => 'indigo', 'icon' => ''])

@php
$colors = [
    'indigo'  => 'bg-indigo-50 text-indigo-600 border-l-indigo-500',
    'emerald' => 'bg-emerald-50 text-emerald-600 border-l-emerald-500',
    'amber'   => 'bg-amber-50 text-amber-600 border-l-amber-500',
    'red'     => 'bg-red-50 text-red-600 border-l-red-500',
    'blue'    => 'bg-blue-50 text-blue-600 border-l-blue-500',
];
$colorClass = $colors[$color] ?? $colors['indigo'];
@endphp

<div class="bg-white rounded-xl border border-slate-200 border-l-4 {{ $colorClass }} p-5 shadow-sm">
    <p class="text-sm text-slate-500 font-medium">{{ $label }}</p>
    <p class="text-3xl font-bold mt-1 text-slate-900">{{ $value }}</p>
</div>
