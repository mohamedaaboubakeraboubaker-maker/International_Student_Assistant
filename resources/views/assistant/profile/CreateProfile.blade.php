<x-onboarding>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Student Profile') }}
            </h2>

            <a
                href="{{ route('student.dashboard') }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Dashboard') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Profile Information') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Create your student profile complete so assistants can manage your applications effectively.') }}
                    </p>
                </div>

                <form method="POST" action="{{ route('assistant.profile.store') }}" enctype="multipart/form-data" class="space-y-6 px-6 py-6">
                    @csrf
                    
                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="phone" :value="__('Phone')" />
                            <x-text-input
                                id="phone"
                                name="phone"
                                type="text"
                                required
                                class="mt-1 block w-full"
                                :value="old('phone')"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>

                        <div>
                            <x-input-label for="specialization" :value="__('Specialization')" />
                            <x-text-input
                                id="specialization"
                                name="specialization"
                                type="text"
                                required
                                class="mt-1 block w-full"
                                :value="old('specialization')"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('specialization')" />
                        </div>

                        <div>
                            <x-input-label for="Years Of Experienc" :value="__('Years Of Experience')" />
                            <x-text-input
                                id="years_of_experience"
                                name="years_of_experience"
                                type="text"
                                required
                                class="mt-1 block w-full"
                                :value="old('years_of_experience')"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('years_of_experienc')" />
                        </div>

                        <div>
                            <x-input-label for="bio" :value="__('Bio')" />
                            <x-text-input
                                id="bio"
                                name="bio"
                                type="text"
                                required
                                class="mt-1 block w-full"
                                :value="old('bio')"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
                        </div>

                        
                    </div>
                    <div>
                            <x-input-label for="profile_image" :value="__('Profile Image')" />
                            <input
                                id="profile_image"
                                name="profile_image"
                                type="file"
                                accept="image/*"
                                class="mt-1 block w-full rounded-md border border-gray-300"/>

                            <p class="mt-2 text-sm text-slate-500">
                                {{ __('Allowed: jpg, jpeg, png.') }}
                            </p>
                            <x-input-error class="mt-2" :messages="$errors->get('profile_image')" />
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Save Profile') }}</x-primary-button>

                        @if (session('status') === 'student-profile-created')
                            <p class="text-sm font-medium text-emerald-600">{{ __('Profile created successfully.') }}</p>
                        @endif
                    </div>
                </form>
    </div>
</x-onboarding>
