@php
    $user = auth()->user();

    $applicationsRoute = match (true) {
        $user?->isAdmin()     => route('admin.applications.index'),
        $user?->isAssistant() => route('assistant.applications.index'),
        default               => route('student.applications.index'),
    };

    $assignmentsRoute  = $user?->isAdmin() ? route('admin.assignments.index') : null;
    $usersRoute        = $user?->isAdmin() ? route('admin.users.index')        : null;
    $universitiesRoute = $user?->isAdmin() ? route('admin.universities.index') : null;

    $messagesRoute = match (true) {
        $user?->isAssistant() => route('assistant.messages.index'),
        $user?->isStudent()   => route('student.messages.index'),
        default               => null,
    };

    $notificationsRoute = match (true) {
        $user?->isAssistant() => route('assistant.notifications.index'),
        $user?->isStudent()   => route('student.notifications.index'),
        default               => null,
    };
@endphp

{{-- Mobile overlay --}}
<div
    x-show="sidebarOpen"
    x-transition:enter="transition-opacity ease-linear duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-20 bg-slate-900/50 lg:hidden"
    @click="sidebarOpen = false"
></div>

{{-- Sidebar --}}
<aside
    class="fixed inset-y-0 left-0 z-30 flex flex-col bg-slate-900 transition-all duration-300 ease-in-out lg:relative lg:translate-x-0 flex-shrink-0"
    :class="{
        '-translate-x-full': !sidebarOpen,
        'translate-x-0': sidebarOpen,
        'w-64': !sidebarCollapsed,
        'w-16': sidebarCollapsed
    }"
>
    {{-- Logo + collapse toggle --}}
    <x-sidebar-logo />

    {{-- Nav links --}}
    <nav class="flex-1 overflow-y-auto overflow-x-hidden py-4 px-2 space-y-0.5">

        <x-sidebar-link
            :href="route('dashboard')"
            :active="request()->routeIs('dashboard') || request()->routeIs('*.dashboard')"
            label="Dashboard">
            <x-slot name="icon">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </x-slot>
        </x-sidebar-link>

        <x-sidebar-link
            :href="$applicationsRoute"
            :active="request()->routeIs('*.applications.*')"
            label="Applications">
            <x-slot name="icon">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </x-slot>
        </x-sidebar-link>

        @if ($messagesRoute)
            <x-sidebar-link
                :href="$messagesRoute"
                :active="request()->routeIs('*.messages.*')"
                label="Messages">
                <x-slot name="icon">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </x-slot>
            </x-sidebar-link>
        @endif

        @if ($notificationsRoute)
            <x-sidebar-link
                :href="$notificationsRoute"
                :active="request()->routeIs('*.notifications.*')"
                label="Notifications">
                <x-slot name="icon">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </x-slot>
            </x-sidebar-link>
        @endif

        @if ($assignmentsRoute || $usersRoute || $universitiesRoute)
            <div x-show="!sidebarCollapsed" class="pt-4 pb-1 px-3">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500">Administration</p>
            </div>
            <div x-show="sidebarCollapsed" class="pt-3 border-t border-slate-800 mx-2"></div>

            @if ($assignmentsRoute)
                <x-sidebar-link
                    :href="$assignmentsRoute"
                    :active="request()->routeIs('admin.assignments.*')"
                    label="Assignments">
                    <x-slot name="icon">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </x-slot>
                </x-sidebar-link>
            @endif

            @if ($usersRoute)
                <x-sidebar-link
                    :href="$usersRoute"
                    :active="request()->routeIs('admin.users.*')"
                    label="Users">
                    <x-slot name="icon">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </x-slot>
                </x-sidebar-link>
            @endif

            @if ($universitiesRoute)
                <x-sidebar-link
                    :href="$universitiesRoute"
                    :active="request()->routeIs('admin.universities.*')"
                    label="Universities">
                    <x-slot name="icon">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </x-slot>
                </x-sidebar-link>
            @endif
        @endif

    </nav>

    {{-- User card --}}
    <x-sidebar-user-card />

</aside>
