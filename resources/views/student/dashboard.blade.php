<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Dashboard') }}
           
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Profile Completion') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $profileCompletion }}%</p>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ __('Complete your student profile to improve application readiness.') }}
                    </p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Total Applications') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $applicationCount }}</p>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ __('Track all university applications from one place.') }}
                    </p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ __('Assigned Assistant') }}</p>
                    <p class="mt-3 text-xl font-semibold text-slate-900">
                        {{ $assignedAssistant?->user?->name ?? __('Not assigned yet') }}
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $assignedAssistant?->specialization ?? __('An assistant will appear here once assigned.') }}
                    </p>
                </div>
            </div>

            <div class="mt-8 grid gap-6 xl:grid-cols-2">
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
                                        <p class="mt-1 text-sm text-slate-500">{{ $application->university->name }}</p>
                                    </div>

                                    <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                                        {{ str($application->status)->replace('_', ' ')->title() }}
                                    </span>
                                </div>
                                <p class="mt-2 text-sm text-slate-500">{{ $application->intake_term }}</p>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('You have not created any applications yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>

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
            </div>

            <div class="mt-8 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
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
</x-app-layout>
