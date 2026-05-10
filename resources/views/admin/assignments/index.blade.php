<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Assistant Assignments') }}
            </h2>

            <a
                href="{{ route('admin.assignments.create') }}"
                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800"
            >
                {{ __('New Assignment') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if (session('status') === 'assignment-created')
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm font-medium text-emerald-700">
                    {{ __('Assignment created successfully.') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Current Assignments') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Monitor which assistants are currently assigned to support which students.') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Student') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Assistant') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Assigned At') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($assignments as $assignment)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $assignment->student->user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $assignment->assistant->user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $assignment->assigned_at ?? __('Not specified') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-sm text-slate-500">
                                        {{ __('No assignments have been created yet.') }}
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
