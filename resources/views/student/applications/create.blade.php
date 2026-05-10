<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Create Application') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Add a university application record so you and your assistant can manage progress from one place.') }}
                </p>
            </div>

            <a
                href="{{ route('student.applications.index') }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Applications') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[1.7fr_0.9fr]">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Application Details') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ __('Create a university application record so you and your assistant can track progress.') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('student.applications.store') }}" class="space-y-6 px-6 py-6">
                        @csrf

                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <x-input-label for="university_id" :value="__('University')" />
                                <select
                                    id="university_id"
                                    name="university_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">{{ __('Select a university') }}</option>
                                    @foreach ($universities as $university)
                                        <option value="{{ $university->id }}" @selected(old('university_id') == $university->id)>
                                            {{ $university->name }} ({{ $university->country }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('university_id')" />
                            </div>

                            <div>
                                <x-input-label for="program_name" :value="__('Program Name')" />
                                <x-text-input
                                    id="program_name"
                                    name="program_name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    :value="old('program_name')"
                                />
                                <x-input-error class="mt-2" :messages="$errors->get('program_name')" />
                            </div>

                            <div>
                                <x-input-label for="intake_term" :value="__('Intake Term')" />
                                <x-text-input
                                    id="intake_term"
                                    name="intake_term"
                                    type="text"
                                    class="mt-1 block w-full"
                                    :value="old('intake_term')"
                                />
                                <x-input-error class="mt-2" :messages="$errors->get('intake_term')" />
                            </div>

                            <div class="md:col-span-2">
                                <x-input-label for="status" :value="__('Initial Status')" />
                                <select
                                    id="status"
                                    name="status"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="draft" @selected(old('status', 'draft') === 'draft')>{{ __('Draft') }}</option>
                                    <option value="submitted" @selected(old('status') === 'submitted')>{{ __('Submitted') }}</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('status')" />
                            </div>

                            <div class="md:col-span-2">
                                <x-input-label for="notes" :value="__('Notes')" />
                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="5"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >{{ old('notes') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Create Application') }}</x-primary-button>
                        </div>
                    </form>
                </div>

                <div class="space-y-6">
                    <div class="app-soft-panel p-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Before You Save') }}</p>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            <li>{{ __('Choose the exact university you plan to apply to.') }}</li>
                            <li>{{ __('Use Draft if you still need to prepare documents.') }}</li>
                            <li>{{ __('Use Submitted once the application has actually been sent.') }}</li>
                        </ul>
                    </div>

                    <div class="app-soft-panel p-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Why This Helps') }}</p>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            {{ __('A complete application record makes messaging, document uploads, and assistant support much easier to manage later.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
