<x-app-layout>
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
</x-app-layout>
