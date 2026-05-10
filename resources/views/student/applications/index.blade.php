<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('My Applications') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Track every university application, check assignment status, and jump back into unfinished work quickly.') }}
                </p>
            </div>

            <a
                href="{{ route('student.applications.create') }}"
                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800"
            >
                {{ __('New Application') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="app-soft-panel p-6">
                    <p class="text-sm font-medium text-slate-500">{{ __('Total Applications') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $applications->count() }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('All applications currently linked to your student account.') }}</p>
                </div>

                <div class="app-soft-panel p-6">
                    <p class="text-sm font-medium text-slate-500">{{ __('Assigned Support') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $applications->whereNotNull('assistant_id')->count() }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Applications that already have assistant support.') }}</p>
                </div>

                <div class="app-soft-panel p-6">
                    <p class="text-sm font-medium text-slate-500">{{ __('Drafts') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $applications->where('status', 'draft')->count() }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Application records that still need completion or submission.') }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Application List') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Review and track the applications you have created for universities.') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('University') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Program') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Assistant') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Status') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($applications as $application)
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-900">{{ $application->university->name }}</p>
                                        <p class="mt-1 text-xs uppercase tracking-[0.18em] text-slate-400">{{ __('University') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-slate-800">{{ $application->program_name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $application->intake_term }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        {{ $application->assistant?->user?->name ?? __('Unassigned') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                                            {{ str($application->status)->replace('_', ' ')->title() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a
                                            href="{{ route('student.applications.show', $application) }}"
                                            class="font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                                        >
                                            {{ __('View') }}
                                        </a>
                                        <span class="mx-2 text-slate-300">|</span>
                                        <a
                                            href="{{ route('student.applications.edit', $application) }}"
                                            class="font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                                        >
                                            {{ __('Edit') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <p class="text-sm font-medium text-slate-700">{{ __('You have not created any applications yet.') }}</p>
                                        <p class="mt-2 text-sm text-slate-500">{{ __('Start your first application to begin tracking documents, communication, and submission status.') }}</p>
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
