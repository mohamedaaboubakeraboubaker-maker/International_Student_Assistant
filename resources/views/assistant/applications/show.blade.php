<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Managed Application Details') }}
            </h2>

            <div class="flex items-center gap-3">
                <a
                    href="{{ route('assistant.messages.create', ['application_id' => $application->id]) }}"
                    class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
                >
                    {{ __('Send Message') }}
                </a>
                <a
                    href="{{ route('assistant.applications.edit', $application) }}"
                    class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800"
                >
                    {{ __('Update Application') }}
                </a>
                <a
                    href="{{ route('assistant.applications.index') }}"
                    class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
                >
                    {{ __('Back to Applications') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if (session('status') === 'assistant-application-updated')
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm font-medium text-emerald-700">
                    {{ __('Application updated successfully.') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">{{ $application->program_name }}</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $application->student->user->name }} - {{ $application->university->name }}
                            </p>
                        </div>

                        <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                            {{ str($application->status)->replace('_', ' ')->title() }}
                        </span>
                    </div>
                </div>

                <div class="grid gap-6 px-6 py-6 md:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('Student') }}</p>
                        <p class="mt-1 text-sm text-slate-800">{{ $application->student->user->name }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('University') }}</p>
                        <p class="mt-1 text-sm text-slate-800">{{ $application->university->name }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('Intake Term') }}</p>
                        <p class="mt-1 text-sm text-slate-800">{{ $application->intake_term }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('Submitted At') }}</p>
                        <p class="mt-1 text-sm text-slate-800">
                            {{ $application->submitted_at ?? __('Not submitted yet') }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm font-medium text-slate-500">{{ __('Notes') }}</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-800">
                            {{ $application->notes ?: __('No notes added.') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Documents') }}</h3>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse ($application->documents as $document)
                        <div class="flex items-center justify-between gap-4 px-6 py-4">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $document->document_type }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $document->original_name }}</p>
                            </div>

                            <a
                                href="{{ route('assistant.applications.documents.download', [$application, $document]) }}"
                                class="text-sm font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                            >
                                {{ __('Download') }}
                            </a>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">
                            {{ __('No documents linked to this application yet.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
