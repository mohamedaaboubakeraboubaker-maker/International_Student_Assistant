@props([
    'href'   => '#',
    'active' => false,
    'label'  => '',
])

<a
    href="{{ $href }}"
    title="{{ $label }}"
    class="group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-150
        {{ $active
            ? 'bg-indigo-600 text-white shadow-sm'
            : 'text-slate-400 hover:bg-slate-800 hover:text-white'
        }}"
>
    {{-- Icon --}}
    <span class="flex-shrink-0 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-white' }}">
        {{ $icon }}
    </span>

    {{-- Label (hidden when sidebar is collapsed) --}}
    <span
        x-show="!sidebarCollapsed"
        x-transition:enter="transition-opacity duration-150 delay-100"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-75"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="flex-1 whitespace-nowrap overflow-hidden"
    >
        {{ $label }}
    </span>

    {{-- Tooltip shown when collapsed (desktop only) --}}
    <div
        x-show="sidebarCollapsed"
        class="pointer-events-none absolute left-full ml-3 hidden lg:block z-50"
    >
        <div class="relative whitespace-nowrap rounded-md bg-slate-800 px-2.5 py-1.5 text-xs font-medium text-white shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-150">
            {{ $label }}
            <div class="absolute top-1/2 -left-1 -translate-y-1/2 border-4 border-transparent border-r-slate-800"></div>
        </div>
    </div>
</a>
