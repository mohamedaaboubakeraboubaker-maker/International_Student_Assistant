<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Assistant Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Assigned Students') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $assignedStudentCount }}</p>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ __('Students currently assigned to your support queue.') }}
                    </p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Managed Applications') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $applicationCount }}</p>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ __('Applications currently connected to your guidance.') }}
                    </p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Specialization') }}</p>
                    <p class="mt-3 text-xl font-semibold text-slate-900">
                        {{ $assistant?->specialization ?? __('Not set yet') }}
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $assistant?->bio ?? __('Complete your assistant profile to show your expertise area.') }}
                    </p>
                </div>
            </div>

            <div class="mt-8 grid gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Recent Assigned Students') }}</h3>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse ($recentAssignedStudents as $assignment)
                            <div class="px-6 py-4">
                                <p class="text-sm font-semibold text-slate-900">
                                    {{ $assignment->student->user->name }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ __('Assigned on') }} {{ $assignment->assigned_at ?? __('Not specified') }}
                                </p>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('No students have been assigned yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Recent Applications') }}</h3>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse ($recentApplications as $application)
                            <div class="px-6 py-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $application->program_name }}</p>
                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $application->student->user->name }} - {{ $application->university->name }}
                                        </p>
                                    </div>

                                    <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                                        {{ str($application->status)->replace('_', ' ')->title() }}
                                    </span>
                                </div>
                                <p class="mt-2 text-sm text-slate-500">{{ $application->intake_term }}</p>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('No managed applications yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Recent Messages') }}</h3>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse ($recentMessages as $message)
                            <div class="px-6 py-4">
                                <p class="text-sm font-semibold text-slate-900">{{ $message->subject ?? __('New message') }}</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ __('From') }} {{ $message->sender->name }}
                                    @if ($message->application)
                                        {{ __('about') }} {{ $message->application->university->name }}
                                    @endif
                                </p>
                                <p class="mt-2 text-sm text-slate-700">{{ $message->body }}</p>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('No messages yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Recent Notifications') }}</h3>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse ($recentNotifications as $notification)
                            <div class="px-6 py-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $notification->title }}</p>
                                        <p class="mt-1 text-sm text-slate-700">{{ $notification->body }}</p>
                                    </div>

                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                                        {{ str($notification->type)->replace('_', ' ')->title() }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('No notifications yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
