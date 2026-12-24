@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-xl px-3 py-2.5 transition hover:bg-blue-50 active:bg-blue-100 text-blue-900 font-medium focus:outline-none'
            : 'block w-full rounded-xl px-3 py-2.5 transition hover:bg-slate-100 active:bg-slate-200 text-slate-600 font-medium focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
