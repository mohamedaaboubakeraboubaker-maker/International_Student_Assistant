{{-- <x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Admin Dashboard') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Monitor the platform and jump directly into core admin tasks.') }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto space-y-8 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Total Users') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['users'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('All admin, student, and assistant accounts.') }}</p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Students') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['students'] }}</p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Assistants') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['assistants'] }}</p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Universities') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['universities'] }}</p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Applications') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['applications'] }}</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-3">
                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Assignments') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['assignments'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Active student-assistant assignment records.') }}</p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Unassigned Applications') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['unassignedApplications'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Applications that still need assistant support.') }}</p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Quick Focus') }}</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ __('Use the quick links below to move faster.') }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('This dashboard is now your main admin control center.') }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Quick Actions') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Jump directly into the most common admin tasks.') }}
                    </p>
                </div>

                <div class="grid gap-6 px-6 py-6 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($quickLinks as $link)
                        <a
                            href="{{ $link['route'] }}"
                            class="rounded-lg border border-slate-200 bg-slate-50 p-5 transition hover:border-slate-300 hover:bg-white"
                        >
                            <p class="text-sm font-semibold text-slate-900">{{ __($link['label']) }}</p>
                            <p class="mt-2 text-sm text-slate-500">{{ __($link['description']) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Recent Users') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ __('Newest accounts added to the platform.') }}
                        </p>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse ($recentUsers as $recentUser)
                            <div class="flex items-center justify-between gap-4 px-6 py-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $recentUser->name }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $recentUser->email }}</p>
                                </div>

                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    {{ str($recentUser->role)->title() }}
                                </span>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('No users have been created yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Recent Assignments') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ __('Latest assistant assignments made by admins.') }}
                        </p>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse ($recentAssignments as $assignment)
                            <div class="flex items-center justify-between gap-4 px-6 py-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        {{ $assignment->student->user->name }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ __('Assigned to') }} {{ $assignment->assistant->user->name }}
                                    </p>
                                </div>

                                <span class="text-sm text-slate-500">
                                    {{ $assignment->assigned_at ?? __('Not specified') }}
                                </span>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('No assignments have been created yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Recent Applications') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Latest submitted or drafted university applications in the system.') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Student') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Assistant') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('University') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Program') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($recentApplications as $application)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        {{ $application->student->user->name }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        {{ $application->assistant?->user?->name ?? __('Unassigned') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        {{ $application->university->name }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        {{ $application->program_name }}
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                            {{ str($application->status)->replace('_', ' ')->title() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                        {{ __('No applications have been created yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}



<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <h2 class="text-base font-semibold text-slate-800 leading-tight">Admin Dashboard</h2>
            <span class="text-slate-300">/</span>
            <span class="text-sm text-slate-400">{{ now()->format('l, F j, Y') }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Primary Stats Row --}}
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Total Users</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $totalUsers ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">All admin, student, and assistant accounts.</p>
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
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Students</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $studentCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">Enrolled student accounts.</p>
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
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Assistants</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $assistantCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">Active assistant accounts.</p>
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
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Universities</p>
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
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Assignments</p>
                            <p class="mt-2 text-4xl font-bold text-slate-800">{{ $assignmentCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">Active student-assistant assignment records.</p>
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
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Unassigned Applications</p>
                            <p class="mt-2 text-4xl font-bold text-rose-500">{{ $unassignedCount ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-400">Applications that still need assistant support.</p>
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
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 hover:bg-white/20 px-4 py-2 text-sm font-medium text-white transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Manage Users
                        </a>
                        <a href="{{ route('admin.applications.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 hover:bg-white/20 px-4 py-2 text-sm font-medium text-white transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Applications
                        </a>
                        <a href="{{ route('admin.assignments.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 hover:bg-white/20 px-4 py-2 text-sm font-medium text-white transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            Assignments
                        </a>
                        <a href="{{ route('admin.universities.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 hover:bg-white/20 px-4 py-2 text-sm font-medium text-white transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Universities
                        </a>
                    </div>
                </div>
            </div>

            {{-- Recent Users + Recent Assignments --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                {{-- Recent Users --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">Recent Users</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Newest accounts added to the platform.</p>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">View all →</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @forelse ($recentUsers ?? [] as $user)
                            <li class="flex items-center justify-between px-6 py-3.5 hover:bg-slate-50 transition-colors">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-xs font-bold text-indigo-600">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                                @php
                                    $roleColors = [
                                        'admin'     => 'bg-violet-100 text-violet-700',
                                        'assistant' => 'bg-sky-100 text-sky-700',
                                        'student'   => 'bg-emerald-100 text-emerald-700',
                                    ];
                                    $roleClass = $roleColors[$user->role ?? ''] ?? 'bg-slate-100 text-slate-600';
                                @endphp
                                <span class="ml-4 flex-shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $roleClass }}">
                                    {{ ucfirst($user->role ?? 'user') }}
                                </span>
                            </li>
                        @empty
                            <li class="px-6 py-8 text-center text-sm text-slate-400">No recent users found.</li>
                        @endforelse
                    </ul>
                </div>

                {{-- Recent Assignments --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">Recent Assignments</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Latest assistant assignments made by admins.</p>
                        </div>
                        <a href="{{ route('admin.assignments.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">View all →</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @forelse ($recentAssignments ?? [] as $assignment)
                            <li class="flex items-center justify-between px-6 py-4 hover:bg-slate-50 transition-colors">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $assignment->student->name ?? '—' }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Assigned to {{ $assignment->assistant->name ?? '—' }}</p>
                                </div>
                                <span class="text-xs text-slate-400 flex-shrink-0">
                                    {{ optional($assignment->created_at)->format('Y-m-d') }}
                                </span>
                            </li>
                        @empty
                            <li class="px-6 py-8 text-center text-sm text-slate-400">No recent assignments found.</li>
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
                    <a href="{{ route('admin.applications.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">View all →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-slate-50">
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Student</th>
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
                                    <td class="px-6 py-4 text-sm font-medium text-slate-800 whitespace-nowrap">
                                        {{ $application->student->name ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">
                                        {{ $application->assistant->name ?? 'Unassigned' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">
                                        {{ $application->university->name ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">
                                        {{ $application->program ?? '—' }}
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



