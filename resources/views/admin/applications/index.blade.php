<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Application Monitoring') }}
            </h2>

            <a
                href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Dashboard') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Application List') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Monitor applications across students, assistants, and universities.') }}
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.applications.index') }}" class="flex flex-col gap-4 border-b border-slate-200 px-6 py-4 md:flex-row md:items-end">
                    <div class="w-full md:max-w-xs">
                        <x-input-label for="status" :value="__('Filter by Status')" />
                        <select
                            id="status"
                            name="status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">{{ __('All statuses') }}</option>
                            @foreach ($statusOptions as $status)
                                <option value="{{ $status }}" @selected($selectedStatus === $status)>
                                    {{ str($status)->replace('_', ' ')->title() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>{{ __('Apply Filter') }}</x-primary-button>
                        <a href="{{ route('admin.applications.index') }}" class="text-sm font-medium text-slate-600 underline decoration-slate-300 underline-offset-4">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Student') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Assistant') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('University') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Program') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Status') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($applications as $application)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $application->student->user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $application->assistant?->user?->name ?? __('Unassigned') }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $application->university->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $application->program_name }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                                            {{ str($application->status)->replace('_', ' ')->title() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a
                                            href="{{ route('admin.applications.show', $application) }}"
                                            class="font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                                        >
                                            {{ __('View') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                                        {{ __('No applications matched the current filter.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
