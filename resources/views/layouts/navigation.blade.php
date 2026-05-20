<nav x-data="{ open: false }" class="border-b border-slate-200 bg-white">
    @php
        $user = auth()->user();

        $applicationsRoute = match (true) {
            $user?->isAdmin() => route('admin.applications.index'),
            $user?->isAssistant() => route('assistant.applications.index'),
            default => route('student.applications.index'),
        };

        $assignmentsRoute = $user?->isAdmin() ? route('admin.assignments.index') : null;
        $usersRoute = $user?->isAdmin() ? route('admin.users.index') : null;
        $universitiesRoute = $user?->isAdmin() ? route('admin.universities.index') : null;
        $messagesRoute = match (true) {
            $user?->isAssistant() => route('assistant.messages.index'),
            $user?->isStudent() => route('student.messages.index'),
            default => null,
        };

        $notificationsRoute = match (true) {
            $user?->isAssistant() => route('assistant.notifications.index'),
            $user?->isStudent() => route('student.notifications.index'),
            default => null,
        };
    @endphp
    <!-- Primary Navigation Menu -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="flex flex-shrink-0 items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-auto w-auto text-slate-700" />
                    </a>
                </div>
                <!-- Navigation Links -->
                {{-- hidden sm:ml-10 sm:flex sm:items-center sm:space-x-1 --}}
                    <div class="hidden sm:ml-10 sm:flex sm:items-center sm:space-x-1">
                    <x-nav-link  :href="route('dashboard')" :active="request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('student.dashboard') || request()->routeIs('assistant.dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="$applicationsRoute" :active="request()->routeIs('student.applications.*') || request()->routeIs('admin.applications.*') || request()->routeIs('assistant.applications.*')">
                        {{ __('Applications') }}
                    </x-nav-link>
                    @if ($messagesRoute)
                        <x-nav-link :href="$messagesRoute" :active="request()->routeIs('student.messages.*') || request()->routeIs('assistant.messages.*')">
                            {{ __('Messages') }}
                        </x-nav-link>
                    @endif
                    @if ($notificationsRoute)
                        <x-nav-link :href="$notificationsRoute" :active="request()->routeIs('student.notifications.*') || request()->routeIs('assistant.notifications.*')">
                            {{ __('Notifications') }}
                        </x-nav-link>
                    @endif 
                        @if ($assignmentsRoute)
                        <x-nav-link :href="$assignmentsRoute" :active="request()->routeIs('admin.assignments.*')">
                            {{ __('Assignments') }}
                        </x-nav-link>
                    @endif 
                    {{-- for admin --}}
                        @if ($usersRoute)
                        <x-nav-link :href="$usersRoute" :active="request()->routeIs('admin.users.*')">
                            {{ __('Users') }}
                        </x-nav-link>
                    @endif 
                    {{-- for admin --}}
                        @if ($universitiesRoute)
                        <x-nav-link :href="$universitiesRoute" :active="request()->routeIs('admin.universities.*')">
                            {{ __('Universities') }}
                        </x-nav-link>
                    @endif
                </div>

            </div>
 

            {{-- right dropdown --}}
            <!-- Settings Dropdown sagda olana menu -->
            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                <div class="mr-4 hidden text-xs font-semibold uppercase tracking-[0.16em] text-slate-400 xl:block">
                    {{ str($user?->role ?? 'guest')->replace('_', ' ')->title() }}
                </div>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button  
                        class="inline-flex items-center rounded-md px-3 py-2 text-sm font-medium leading-4 text-slate-600 transition duration-150 ease-in-out hover:bg-slate-50 hover:text-slate-900 focus:outline-none">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
                <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-slate-500 transition duration-150 ease-in-out hover:bg-slate-50 hover:text-slate-700 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div> 
        </div>
    </div> 

    <!-- Responsive Navigation Menu -->
     <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-slate-200 bg-white sm:hidden">
        <div class="space-y-1 px-3 pb-3 pt-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('student.dashboard') || request()->routeIs('assistant.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="$applicationsRoute" :active="request()->routeIs('student.applications.*') || request()->routeIs('admin.applications.*') || request()->routeIs('assistant.applications.*')">
                {{ __('Applications') }}
            </x-responsive-nav-link>

            @if ($messagesRoute)
                <x-responsive-nav-link :href="$messagesRoute" :active="request()->routeIs('student.messages.*') || request()->routeIs('assistant.messages.*')">
                    {{ __('Messages') }}
                </x-responsive-nav-link>
            @endif

            @if ($notificationsRoute)
                <x-responsive-nav-link :href="$notificationsRoute" :active="request()->routeIs('student.notifications.*') || request()->routeIs('assistant.notifications.*')">
                    {{ __('Notifications') }}
                </x-responsive-nav-link>
            @endif

            @if ($assignmentsRoute)
                <x-responsive-nav-link :href="$assignmentsRoute" :active="request()->routeIs('admin.assignments.*')">
                    {{ __('Assignments') }}
                </x-responsive-nav-link>
            @endif

            @if ($usersRoute)
                <x-responsive-nav-link :href="$usersRoute" :active="request()->routeIs('admin.users.*')">
                    {{ __('Users') }}
                </x-responsive-nav-link>
            @endif

            @if ($universitiesRoute)
                <x-responsive-nav-link :href="$universitiesRoute" :active="request()->routeIs('admin.universities.*')">
                    {{ __('Universities') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
         <div class="border-t border-slate-200 px-4 pb-4 pt-4">
            <div class="px-4">
                <div class="text-base font-medium text-slate-800">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-slate-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div> 
    </div> 
</nav>




