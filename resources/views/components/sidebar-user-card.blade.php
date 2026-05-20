<div class="flex-shrink-0 border-t border-slate-800">

    {{-- Expanded --}}
    <div x-show="!sidebarCollapsed" class="flex items-center gap-3 px-4 py-3.5">
        <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center flex-shrink-0">
                @if(Auth::user()->role === 'student' && Auth::user()->student?->profile_image_url)
                        <img
                            src="{{ Auth::user()->student->profile_image_url }}"
                            class="w-8 h-8 rounded-full object-cover"
                        >
                        @elseif(Auth::user()->role === 'assistant' && Auth::user()->assistant?->profile_image_url)
                                <img
                                    src="{{ Auth::user()->assistant->profile_image_url }}"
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
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
            <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</p>
        </div>
        
        <a href="{{ route('student.profile.edit') }}" class="flex-shrink-0 text-slate-400 hover:text-white transition-colors" title="Profile settings">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </a>
    </div>

    {{-- Collapsed (icon only) --}}
    <div x-show="sidebarCollapsed" class="flex justify-center py-3.5">
        <a href="{{ route('student.profile.edit') }}" title="{{ Auth::user()->name }}">
            <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center">
                    @if(Auth::user()->role === 'student' && Auth::user()->student?->profile_image_url)
                        <img
                            src="{{ Auth::user()->student->profile_image_url }}"
                            class="w-8 h-8 rounded-full object-cover"
                        >
                        @elseif(Auth::user()->role === 'assistant' && Auth::user()->assistant?->profile_image_url)
                                    <img
                                        src="{{ Auth::user()->assistant->profile_image_url }}"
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
        </a>
    </div>

</div>
