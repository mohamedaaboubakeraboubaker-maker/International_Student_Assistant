<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Assistant Profile') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Profile Information') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Complete your assistant profile so students and admins can understand your expertise and availability.') }}
                    </p>
                </div>

                <form method="POST" action="{{ route('assistant.profile.update') }}" class="space-y-6 px-6 py-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="phone" :value="__('Phone')" />
                            <x-text-input
                                id="phone"
                                name="phone"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('phone', $assistant->phone)"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>

                        <div>
                            <x-input-label for="specialization" :value="__('Specialization')" />
                            <x-text-input
                                id="specialization"
                                name="specialization"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('specialization', $assistant->specialization)"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('specialization')" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="years_of_experience" :value="__('Years of Experience')" />
                            <x-text-input
                                id="years_of_experience"
                                name="years_of_experience"
                                type="number"
                                min="0"
                                max="60"
                                class="mt-1 block w-full"
                                :value="old('years_of_experience', $assistant->years_of_experience)"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('years_of_experience')" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="bio" :value="__('Bio')" />
                            <textarea
                                id="bio"
                                name="bio"
                                rows="5"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('bio', $assistant->bio) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('Save Profile') }}
                            </x-primary-button>

                            @if (session('status') === 'student-profile-created')
                                <p class="text-sm font-medium text-emerald-600">
                                    {{ __('Profile created successfully.') }}
                                </p>
                            @endif
                            </div>                
                </form>
                    <div class="space-y-6 px-6 py-6">
                            <div>
                                @include('profile.partials.delete-user-form')
                            </div>
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>
