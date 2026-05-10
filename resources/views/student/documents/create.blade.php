<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Upload Document') }}
            </h2>

            <a
                href="{{ route('student.applications.show', $application) }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Application') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Document Information') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Upload a supporting file for this university application.') }}
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route('student.applications.documents.store', $application) }}"
                    enctype="multipart/form-data"
                    class="space-y-6 px-6 py-6"
                >
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <x-input-label for="document_type" :value="__('Document Type')" />
                            <x-text-input
                                id="document_type"
                                name="document_type"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('document_type')"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('document_type')" />
                        </div>

                        <div>
                            <x-input-label for="file" :value="__('File')" />
                            <input
                                id="file"
                                name="file"
                                type="file"
                                class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500"
                            >
                            <p class="mt-2 text-sm text-slate-500">
                                {{ __('Allowed: pdf, jpg, jpeg, png, doc, docx. Maximum 5 MB.') }}
                            </p>
                            <x-input-error class="mt-2" :messages="$errors->get('file')" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Upload Document') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
