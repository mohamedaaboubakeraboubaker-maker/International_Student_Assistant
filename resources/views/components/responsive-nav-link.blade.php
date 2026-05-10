@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-md bg-slate-100 px-4 py-3 text-start text-base font-semibold text-slate-900 transition duration-150 ease-in-out'
            : 'block w-full rounded-md px-4 py-3 text-start text-base font-medium text-slate-600 transition duration-150 ease-in-out hover:bg-slate-50 hover:text-slate-900';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
