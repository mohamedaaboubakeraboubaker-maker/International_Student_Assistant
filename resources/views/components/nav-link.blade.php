@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-slate-900 px-3 py-5 text-sm font-semibold leading-5 text-slate-900 transition duration-150 ease-in-out'
            : 'inline-flex items-center border-b-2 border-transparent px-3 py-5 text-sm font-medium leading-5 text-slate-500 transition duration-150 ease-in-out hover:border-slate-300 hover:text-slate-900';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
