<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Managed Applications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Assigned Application List') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Review the student applications currently assigned to you.') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Student') }}</th>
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
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $application->university->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $application->program_name }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                                            {{ str($application->status)->replace('_', ' ')->title() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a
                                            href="{{ route('assistant.applications.show', $application) }}"
                                            class="font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                                        >
                                            {{ __('View') }}
                                        </a>
                                        <span class="mx-2 text-slate-300">|</span>
                                        <a
                                            href="{{ route('assistant.applications.edit', $application) }}"
                                            class="font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                                        >
                                            {{ __('Update') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                        {{ __('No applications are assigned to you yet.') }}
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
