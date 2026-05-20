<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <h2 class="text-base font-semibold text-slate-800 leading-tight">{{ __('Student Dashboard') }}</h2>
            <span class="text-slate-300">/</span>
            <span class="text-sm text-slate-400">{{ now()->format('l, F j, Y') }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    @if (session('success'))
                    <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                        </div>
                    @endif
            {{-- Primary Stats Row --}}
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">{{ __('Profile Completion') }}</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $profileCompletion ?? 0 }}%</p>
                            <p class="mt-2 text-xs text-slate-400">{{ __('Complete your student profile to improve application readiness.') }}</p>
                        </div>
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">{{__('Total Applications')}}</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $applicationCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">{{ __('Track all university applications from one place.') }}</p>
                        </div>
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-sky-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0121 13c0 5.523-4.477 10-9 10S3 18.523 3 13c0-.954.116-1.88.34-2.763L12 14z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">{{ __('Assigned Assistant')}}</p>
                            
                            <p class="mt-2 text-xs text-slate-400">{{ $assignedAssistant?->user?->name ?? __('Not assigned yet') }}</p>
                            <p class="mt-2 text-xs text-slate-400">{{ $assignedAssistant?->specialization ?? __('An assistant will appear here once assigned.') }}</p>
                        </div>
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-violet-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">{{ __('Recent Applications') }}</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $universityCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">Registered partner universities.</p>
                        </div>
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Secondary Stats Row --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Applications</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $applicationCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">Total submitted applications.</p>
                        </div>
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Accepted Applications</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $assignmentCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">number of accepted records</p>
                        </div>
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-teal-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Unaccepted Applications</p>
                            <p class="mt-2 text-4xl font-bold text-rose-500">{{ $unassignedCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">number of unaccepted records</p>
                        </div>
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-rose-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Focus Banner --}}
            <div class="bg-indigo-600 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-indigo-300">Quick Focus</p>
                        <p class="mt-1 text-lg font-bold text-white">Use the quick links below to move faster.</p>
                        <p class="mt-0.5 text-sm text-indigo-200">This dashboard is now your main admin control center.</p>
                    </div>
                    
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('student.messages.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 hover:bg-white/20 px-4 py-2 text-sm font-medium text-white transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Messages
                        </a>
                        <a href="{{ route('student.notifications.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 hover:bg-white/20 px-4 py-2 text-sm font-medium text-white transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Notifications
                        </a>
                        
                        <a href="{{ route('student.applications.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 hover:bg-white/20 px-4 py-2 text-sm font-medium text-white transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            Applications
                        </a>
                       
                    </div>
                </div>
            </div>

            {{-- Recent Messages + Recent &Applications --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                {{-- Recent Messages --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">My Applications</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Newest accounts added to the platform.</p>
                        </div>
                        <a href="{{ route('student.messages.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">View all →</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @forelse ($recentMessages ?? [] as $message)
                            <li class="flex items-center justify-between px-6 py-4 hover:bg-slate-50 transition-colors">
                                <!-- LEFT -->
                                <div class="flex items-center gap-3 min-w-0">
                                    <!-- Avatar -->
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-sm font-bold text-indigo-600">
                                            {{ strtoupper(substr($message->sender->name , 0, 1)) }}
                                        </span>
                                    </div>
                                    <!-- Name + Message -->
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 truncate">
                                            {{ $message->sender->name }}
                                        </p>

                                        <p class="text-sm text-slate-500 truncate">
                                            {{ $message->body }}
                                        </p>
                                    </div>
                                </div>
                                <!-- RIGHT -->
                                <div class="flex flex-col items-end gap-2 ml-4">
                                    <!-- Time -->
                                    <span class="text-xs text-slate-400">
                                        {{ $message->created_at->diffForHumans() }}
                                    </span>
                                    <!-- Notification Badge -->
                                    <span class="w-5 h-5 flex items-center justify-center rounded-full bg-indigo-500 text-white text-[10px] font-semibold">
                                        {{ $messageCount ?? 0 }}
                                    </span>
                                </div>
                            </li>
                        @empty
                            <li class="px-6 py-8 text-center text-sm text-slate-400">No recent users found.</li>
                        @endforelse
                    </ul>
                </div>

                {{-- Recent Notification --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">Recent Notifications</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Latest Notifications</p>
                        </div>
                        <a href="{{ route('student.notifications.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">View all →</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @forelse ($recentNotifications ?? [] as $notifications)
                            <li class="flex items-center justify-between px-6 py-4 hover:bg-slate-50 transition-colors">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $notifications->title ?? '—' }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5"> {{ $notifications->body ?? '—' }}</p>
                                </div>
                                <span class="text-xs text-slate-400 flex-shrink-0">
                                    {{ optional($notifications->created_at)->format('Y-m-d') }}
                                </span>
                            </li>
                        @empty
                            <li class="px-6 py-8 text-center text-sm text-slate-400">No recent Notifications</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Recent Applications Table --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800">Recent Applications</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Latest submitted or drafted university applications in the system.</p>
                    </div>

                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-slate-50">
                                
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Assistant</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">University</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Program</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentApplications ?? [] as $application)
                                @php
                                    $statusColors = [
                                        'draft'     => 'bg-amber-100 text-amber-700',
                                        'submitted' => 'bg-sky-100 text-sky-700',
                                        'accepted'  => 'bg-emerald-100 text-emerald-700',
                                        'rejected'  => 'bg-rose-100 text-rose-700',
                                        'pending'   => 'bg-slate-100 text-slate-600',
                                    ];
                                    $status = strtolower($application->status ?? 'draft');
                                    $statusClass = $statusColors[$status] ?? 'bg-slate-100 text-slate-600';
                                @endphp
                                <tr class="hover:bg-slate-50 transition-colors">
                                    
                                    <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">
                                        {{ $application->assistant->name ?? 'Unassigned' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">
                                        {{ $application->university->name ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">
                                        {{ $application->program_name?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusClass }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">No recent applications found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>




{{-- new app --}}

{{-- 
<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">
            {{ __('Student Dashboard') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-slate-100 py-8">
        <div class="mx-auto max-w-7xl px-6 space-y-8">

            {{-- Welcome Banner --}}
            {{-- <div class="rounded-3xl bg-gradient-to-r from-blue-600 via-purple-500 to-pink-500 p-8 text-white shadow-lg"> --}}
                {{-- <h1 class="text-4xl font-bold"> --}}
                    {{-- Welcome back! --}}
                {{-- </h1> --}}
                {{-- <p class="mt-2 text-lg text-white/90"> --}}
                    {{-- Track your applications, messages, and progress from one place. --}}
                {{-- </p> --}}
            {{-- </div> --}}

            {{-- Stats Cards --}}
            {{-- <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4"> --}}

                {{-- Profile Completion --}}
                {{-- <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        {{ __('Profile Completion') }}
                    </p>
                    <p class="mt-4 text-4xl font-bold text-slate-900">
                        {{ $profileCompletion }}%
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        Complete your profile
                    </p>
                </div> --}}

                {{-- Applications --}}
                {{-- <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        {{ __('Applications') }}
                    </p>
                    <p class="mt-4 text-4xl font-bold text-slate-900">
                        {{ $applicationCount }}
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        Total submitted
                    </p>
                </div> --}}

                {{-- Assistant --}}
                {{-- <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        {{ __('Assigned Assistant') }}
                    </p>
                    <p class="mt-4 text-xl font-semibold text-slate-900">
                        {{ $assignedAssistant?->user?->name ?? __('Not assigned') }}
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $assignedAssistant?->specialization ?? __('Waiting assignment') }}
                    </p>
                </div> --}}

                {{-- Notifications Count --}}
                {{-- <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        {{ __('Notifications') }}
                    </p>
                    <p class="mt-4 text-4xl font-bold text-slate-900">
                        {{ $recentNotifications->count() }}
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        Recent updates
                    </p>
                </div>

            </div> --}}

            {{-- Main Grid --}}
            {{-- <div class="grid gap-8 xl:grid-cols-3"> --}}

                {{-- Applications --}}
                {{-- <div class="xl:col-span-2 rounded-2xl bg-white shadow-sm">
                    <div class="border-b px-6 py-5">
                        <h3 class="text-xl font-semibold text-slate-900">
                            Recent Applications
                        </h3>
                    </div>

                    <div class="divide-y">
                        @forelse ($recentApplications as $application)
                            <div class="px-6 py-5">
                                <div class="flex justify-between">
                                    <div>
                                        <p class="font-semibold text-slate-900">
                                            {{ $application->program_name }}
                                        </p>
                                        <p class="text-sm text-slate-500">
                                            {{ $application->university->name }}
                                        </p>
                                    </div>

                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ str($application->status)->replace('_', ' ')->title() }}
                                    </span>
                                </div>

                                <p class="mt-2 text-sm text-slate-500">
                                    {{ $application->intake_term }}
                                </p>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-slate-500">
                                No applications yet.
                            </div>
                        @endforelse
                    </div>
                </div> --}}

                {{-- Messages --}}
                {{-- <div class="rounded-2xl bg-white shadow-sm">
                    <div class="border-b px-6 py-5">
                        <h3 class="text-xl font-semibold text-slate-900">
                            Recent Messages
                        </h3>
                    </div>

                    <div class="divide-y">
                        @forelse ($recentMessages as $message)
                            <div class="px-6 py-5">
                                <p class="font-semibold text-slate-900">
                                    {{ $message->subject ?? __('New message') }}
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    From {{ $message->sender->name }}
                                </p>

                                <p class="mt-3 text-sm text-slate-700 line-clamp-3">
                                    {{ $message->body }}
                                </p>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-slate-500">
                                No messages yet.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div> --}}

            {{-- Notifications --}}
            {{-- <div class="rounded-2xl bg-white shadow-sm">
                <div class="border-b px-6 py-5">
                    <h3 class="text-xl font-semibold text-slate-900">
                        Recent Notifications
                    </h3>
                </div>

                <div class="divide-y">
                    @forelse ($recentNotifications as $notification)
                        <div class="px-6 py-5 flex justify-between">
                            <div>
                                <p class="font-semibold text-slate-900">
                                    {{ $notification->title }}
                                </p>
                                <p class="mt-1 text-sm text-slate-600">
                                    {{ $notification->body }}
                                </p>
                            </div>

                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                {{ str($notification->type)->replace('_', ' ')->title() }}
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-slate-500">
                            No notifications yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div> --}}

{{-- </x-app-layout>  --}}


{{-- gbt Mobile --}}


<!-- resources/views/student/dashboard.blade.php -->



{{-- <div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside id="sidebar" class="w-72 bg-gradient-to-b from-indigo-950 to-blue-950 text-white flex flex-col justify-between">

        <div>

            <!-- Logo -->
            <div class="p-6">
                <h1 class="text-3xl font-bold">EduBridge</h1>
                <p class="text-sm text-gray-300">Study Abroad Platform</p>
            </div>

            <!-- Menu -->
            <nav class="mt-8 px-4 space-y-3">

                <a href="#" class="flex items-center gap-3 bg-indigo-600 px-4 py-3 rounded-xl">
                    <span>🏠</span>
                    <span>Dashboard</span>
                </a>

                <a href="#" class="flex items-center gap-3 hover:bg-white/10 px-4 py-3 rounded-xl transition">
                    <span>📄</span>
                    <span>My Applications</span>
                </a>

                <a href="#" class="flex items-center gap-3 hover:bg-white/10 px-4 py-3 rounded-xl transition">
                    <span>📁</span>
                    <span>Documents</span>
                </a>

                <a href="#" class="flex items-center justify-between hover:bg-white/10 px-4 py-3 rounded-xl transition">
                    <div class="flex items-center gap-3">
                        <span>💬</span>
                        <span>Messages</span>
                    </div> --}}
{{-- 
                    <span class="bg-indigo-500 text-xs px-2 py-1 rounded-full">
                        3
                    </span>
                </a>

                <a href="#" class="flex items-center gap-3 hover:bg-white/10 px-4 py-3 rounded-xl transition">
                    <span>🎓</span>
                    <span>Universities</span>
                </a>

                <a href="#" class="flex items-center gap-3 hover:bg-white/10 px-4 py-3 rounded-xl transition">
                    <span>📅</span>
                    <span>Calendar</span>
                </a>

                <a href="#" class="flex items-center gap-3 hover:bg-white/10 px-4 py-3 rounded-xl transition">
                    <span>⚙️</span>
                    <span>Settings</span>
                </a>

            </nav>
        </div>

        <!-- User -->
        <div class="p-5 border-t border-white/10 flex items-center gap-3">

            <img
                src="https://i.pravatar.cc/100"
                class="w-12 h-12 rounded-full"
            >

            <div>
                <h3 class="font-semibold">Ahmet Yılmaz</h3>
                <p class="text-sm text-gray-300">Student</p>
            </div>

        </div>

    </aside>

    <!-- MAIN -->
    <main class="flex-1 p-8">

        <!-- HEADER -->
        <div class="flex items-center justify-between">

            <div>
                <h1 class="text-4xl font-bold text-gray-800">
                    Welcome Back 👋
                </h1>

                <p class="text-gray-500 mt-2">
                    Here’s your application progress.
                </p>
            </div>

            <div class="flex items-center gap-5">

                <button class="relative">
                    🔔

                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                        2
                    </span>
                </button>

                <img
                    src="https://i.pravatar.cc/100"
                    class="w-12 h-12 rounded-full"
                >
            </div>

        </div>

        <!-- STATS -->
        <div class="grid grid-cols-4 gap-6 mt-10">

            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-gray-500">Total Applications</p>
                <h2 class="text-4xl font-bold mt-3">4</h2>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-gray-500">In Progress</p>
                <h2 class="text-4xl font-bold mt-3 text-blue-600">2</h2>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-gray-500">Under Review</p>
                <h2 class="text-4xl font-bold mt-3 text-orange-500">1</h2>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-gray-500">Accepted</p>
                <h2 class="text-4xl font-bold mt-3 text-green-600">1</h2>
            </div>

        </div>

        <!-- CONTENT -->
        <div class="grid grid-cols-3 gap-6 mt-8">

            <!-- APPLICATIONS -->
            <div class="col-span-2 bg-white rounded-2xl p-6 shadow-sm">

                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold">
                        My Applications
                    </h2>

                    <a href="#" class="text-indigo-600">
                        View All
                    </a>
                </div>

                <!-- ITEM -->
                <div class="border rounded-2xl p-5 mb-4">

                    <div class="flex items-center justify-between">

                        <div>
                            <h3 class="font-bold text-lg">
                                University of Toronto
                            </h3>

                            <p class="text-gray-500">
                                MSc in Computer Science
                            </p>
                        </div>

                        <span class="bg-orange-100 text-orange-600 px-4 py-2 rounded-full text-sm">
                            Under Review
                        </span>

                    </div>

                    <!-- Progress -->
                    <div class="w-full h-3 bg-gray-200 rounded-full mt-5">

                        <div class="w-[75%] h-3 bg-indigo-600 rounded-full"></div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="border rounded-2xl p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <h3 class="font-bold text-lg">
                                TU Munich
                            </h3>

                            <p class="text-gray-500">
                                MSc in Robotics
                            </p>
                        </div>

                        <span class="bg-green-100 text-green-600 px-4 py-2 rounded-full text-sm">
                            Accepted
                        </span>

                    </div>

                    <div class="w-full h-3 bg-gray-200 rounded-full mt-5">
                        <div class="w-full h-3 bg-green-500 rounded-full"></div>
                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="space-y-6">

                <!-- DEADLINES -->
                <div class="bg-white rounded-2xl p-6 shadow-sm">

                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold">
                            Deadlines
                        </h2>

                        <a href="#" class="text-indigo-600 text-sm">
                            View All
                        </a>
                    </div>

                    <div class="space-y-4">

                        <div class="border rounded-xl p-4">

                            <h3 class="font-semibold">
                                University of Toronto
                            </h3>

                            <p class="text-gray-500 text-sm mt-1">
                                Document Submission
                            </p>

                            <p class="text-red-500 text-sm mt-2">
                                5 days left
                            </p>

                        </div>

                        <div class="border rounded-xl p-4">

                            <h3 class="font-semibold">
                                Bristol University
                            </h3>

                            <p class="text-gray-500 text-sm mt-1">
                                Additional Documents
                            </p>

                            <p class="text-orange-500 text-sm mt-2">
                                10 days left
                            </p>

                        </div>

                    </div>

                </div>

                <!-- QUICK ACTIONS -->
                <div class="bg-white rounded-2xl p-6 shadow-sm">

                    <h2 class="text-xl font-bold mb-6">
                        Quick Actions
                    </h2>

                    <div class="grid grid-cols-2 gap-4">

                        <button class="border rounded-2xl p-5 hover:bg-gray-50 transition">
                            📤 Upload Document
                        </button>

                        <button class="border rounded-2xl p-5 hover:bg-gray-50 transition">
                            🎓 Find Universities
                        </button>

                        <button class="border rounded-2xl p-5 hover:bg-gray-50 transition">
                            📅 Book Meeting
                        </button>

                        <button class="border rounded-2xl p-5 hover:bg-gray-50 transition">
                            💬 Messages
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div> --}}



