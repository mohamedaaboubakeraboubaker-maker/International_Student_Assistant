<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create Assistant Assignment') }}
            </h2>

            <a
                href="{{ route('admin.assignments.index') }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Assignments') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Assignment Details') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Choose a student and assistant to create a support assignment.') }}
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.assignments.store') }}" class="space-y-6 px-6 py-6">
                    @csrf

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="student_id" :value="__('Student')" />
                            <select
                                id="student_id"
                                name="student_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">{{ __('Select a student') }}</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                        {{ $student->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('student_id')" />
                        </div>

                        <div>
                            <x-input-label for="assistant_id" :value="__('Assistant')" />
                            <select
                                id="assistant_id"
                                name="assistant_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">{{ __('Select an assistant') }}</option>
                                @foreach ($assistants as $assistant)
                                    <option value="{{ $assistant->id }}" @selected(old('assistant_id') == $assistant->id)>
                                        {{ $assistant->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('assistant_id')" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="assigned_at" :value="__('Assigned At')" />
                            <x-text-input
                                id="assigned_at"
                                name="assigned_at"
                                type="date"
                                class="mt-1 block w-full"
                                :value="old('assigned_at')"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('assigned_at')" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Create Assignment') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
