<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Student Profile') }}
            </h2>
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

                <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data" class="space-y-6 px-6 py-6">
                    @csrf
                    @method('PATCH')
                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="phone" :value="__('Phone')" />
                            <x-text-input
                                id="phone"
                                name="phone"
                                type="text"
                                required
                                class="mt-1 block w-full"
                                :value="old('phone', $student->phone)"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>
                        <div>
                            <x-input-label for="date_of_birth" :value="__('Date of Birth')" />
                            <x-text-input
                                id="date_of_birth"
                                name="date_of_birth"
                                type="date"
                                required
                                class="mt-1 block w-full"
                                :value="old('date_of_birth', $student->date_of_birth)"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
                        </div>
                        <div>
                            <x-input-label for="nationality" :value="__('Nationality')" />
                            <x-text-input
                                id="nationality"
                                name="nationality"
                                type="text"
                                required
                                class="mt-1 block w-full"
                                :value="old('nationality', $student->nationality)"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('nationality')" />
                        </div>
                        <div>
                            <x-input-label for="passport_number" :value="__('Passport Number')" />
                            <x-text-input
                                id="passport_number"
                                name="passport_number"
                                type="text"
                                required
                                class="mt-1 block w-full"
                                :value="old('passport_number', $student->passport_number)"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('passport_number')" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="current_country" :value="__('Current Country')" />
                            <x-text-input
                                id="current_country"
                                name="current_country"
                                type="text"
                                required
                                class="mt-1 block w-full"
                                :value="old('current_country', $student->current_country)"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('current_country')" />
                        </div>
                    </div>
                    <div>
                    <div class="space-y-6">
                        <div>
                            <x-input-error class="mt-2" :messages="$errors->get('document_type')" />
                        </div>
                        <div>
                            <x-input-label for="profile_image" :value="__('Profile Image')" />
                        <input
                                id="profile_image"
                                name="profile_image"
                                type="file"
                                accept="image/*"
                                class="mt-1 block w-full rounded-md border border-gray-300"/>
                                @if($student->profile_image)
                                        <img
                                            src="{{ asset('storage/' . $student->profile_image) }}"
                                            class="w-16 h-16 rounded-full object-cover mt-2"
                                        >
                                    @endif
                            <p class="mt-2 text-sm text-slate-500">
                                {{ __('Allowed: pdf, jpg, jpeg, png.') }}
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
                <div class="flex items-center gap-4">
                    <div>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

