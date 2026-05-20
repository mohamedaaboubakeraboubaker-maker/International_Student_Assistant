@props(['header' => null])
@php
    $user = auth()->user();
    
    $profileRoute = match(Auth::user()->role) {
        'student' => route('student.profile.edit'),
        'assistant' => route('assistant.profile.edit'),
        default => '#',
    };

@endphp

<header class="flex h-16 flex-shrink-0 items-center gap-4 bg-white border-b border-slate-200 px-4 sm:px-6">

    {{-- Mobile hamburger --}}
    <button
        @click="sidebarOpen = !sidebarOpen"
        class="lg:hidden -ml-1 flex items-center justify-center w-8 h-8 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- Page title --}}
    <div class="flex-1 min-w-0">
        {!! $header ?? '' !!}
    </div>

    {{-- Right side --}}
    <div class="flex items-center gap-3 flex-shrink-0">

        {{-- Role badge --}}
        <span class="hidden sm:inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wider bg-indigo-50 text-indigo-700">
            {{ str($user?->role ?? 'guest')->replace('_', ' ')->title() }}
        </span>

        {{-- User dropdown --}}
        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors duration-150">
                <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center flex-shrink-0">
                    @if(Auth::user()->role === 'student' && Auth::user()->student?->profile_image_url)
                        <img
                            src="{{ Auth::user()->student->profile_image_url }}"
                            class="w-8 h-8 rounded-full object-cover"
                        >
                        @elseif(Auth::user()->role === 'assistant' && Auth::user()->assistant?->profile_image_url)
                                    <img
                                        src="{{ Auth::user()->assistant->profile_image_url}}"
                                        class="w-8 h-8 rounded-full object-cover"
                                    >
                        @elseif (Auth::user()->role=='admin')
                        <img
                                        src="C:\Users\hp\Desktop\3.Sinif\term_2\men.jpg"
                                        class="w-8 h-8 rounded-full object-cover"
                                    >
                        @else
                                <span class="text-xs font-bold text-white">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                        
                    @endif
                </div>
                    <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </x-slot>

            <x-slot name="content">
                <div class="px-4 py-3 border-b border-slate-100">
                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate mt-0.5">{{ Auth::user()->email }}</p>
                </div>

                <x-dropdown-link :href="$profileRoute">
                    {{ __('Profile') }}
                </x-dropdown-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        {{ __('Log Out') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</header>
