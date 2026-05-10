<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('University Management') }}
            </h2>

            <a
                href="{{ route('admin.universities.create') }}"
                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800"
            >
                {{ __('Add University') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status') === 'university-created')
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm font-medium text-emerald-700">
                    {{ __('University created successfully.') }}
                </div>
            @endif

            @if (session('status') === 'university-updated')
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm font-medium text-emerald-700">
                    {{ __('University updated successfully.') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Name') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Country') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('City') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Applications') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($universities as $university)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $university->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $university->country }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $university->city ?: __('Not set') }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $university->applications_count }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <a
                                            href="{{ route('admin.universities.edit', $university) }}"
                                            class="font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                                        >
                                            {{ __('Edit') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                        {{ __('No universities found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $universities->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
