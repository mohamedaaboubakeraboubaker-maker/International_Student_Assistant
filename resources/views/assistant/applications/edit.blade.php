<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Update Managed Application') }}
            </h2>

            <a
                href="{{ route('assistant.applications.show', $application) }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Details') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Assistant Review') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Update application progress and add assistant notes for the student.') }}
                    </p>
                </div>

                <form method="POST" action="{{ route('assistant.applications.update', $application) }}" class="space-y-6 px-6 py-6">
                    @csrf
                    @method('PATCH')

                    <div class="rounded-lg bg-slate-50 px-4 py-4 text-sm text-slate-700">
                        <p><span class="font-semibold">{{ __('Student:') }}</span> {{ $application->student->user->name }}</p>
                        <p class="mt-1"><span class="font-semibold">{{ __('University:') }}</span> {{ $application->university->name }}</p>
                        <p class="mt-1"><span class="font-semibold">{{ __('Program:') }}</span> {{ $application->program_name }}</p>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select
                                id="status"
                                name="status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                @foreach (['draft', 'submitted', 'in_review', 'accepted', 'rejected'] as $status)
                                    <option value="{{ $status }}" @selected(old('status', $application->status) === $status)>
                                        {{ str($status)->replace('_', ' ')->title() }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Assistant Notes')" />
                            <textarea
                                id="notes"
                                name="notes"
                                rows="6"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('notes', $application->notes) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
