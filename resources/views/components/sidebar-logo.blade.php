<div class="flex h-16 items-center justify-between px-4 border-b border-slate-800 flex-shrink-0">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
        <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0121 13c0 5.523-4.477 10-9 10S3 18.523 3 13c0-.954.116-1.88.34-2.763L12 14z"/>
            </svg>
        </div>
        <span
            x-show="!sidebarCollapsed"
            x-transition:enter="transition-opacity duration-150 delay-100"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-75"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="text-white font-bold text-base truncate"
        >
            {{ config('app.name', 'Laravel') }}
        </span>
    </a>

    <button
        @click="sidebarCollapsed = !sidebarCollapsed"
        class="hidden lg:flex items-center justify-center w-6 h-6 rounded text-slate-400 hover:text-white hover:bg-slate-800 transition-colors flex-shrink-0"
    >
        <svg x-show="!sidebarCollapsed" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
        </svg>
        <svg x-show="sidebarCollapsed" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
        </svg>
    </button>
</div>
