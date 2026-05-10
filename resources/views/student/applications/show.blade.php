<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Application Details') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Review your application record, linked documents, and assistant communication from one page.') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @if ($application->assistant)
                    <a
                        href="{{ route('student.messages.create', ['application_id' => $application->id]) }}"
                        class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
                    >
                        {{ __('Send Message') }}
                    </a>
                @endif
                <a
                    href="{{ route('student.applications.edit', $application) }}"
                    class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800"
                >
                    {{ __('Edit Application') }}
                </a>
                <a
                    href="{{ route('student.applications.index') }}"
                    class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
                >
                    {{ __('Back to Applications') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status') === 'application-created')
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm font-medium text-emerald-700">
                    {{ __('Application created successfully.') }}
                </div>
            @endif

            @if (session('status') === 'application-updated')
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm font-medium text-emerald-700">
                    {{ __('Application updated successfully.') }}
                </div>
            @endif

            @if (session('status') === 'document-uploaded')
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm font-medium text-emerald-700">
                    {{ __('Document uploaded successfully.') }}
                </div>
            @endif

            <div class="grid gap-6 xl:grid-cols-[1.55fr_0.95fr]">
                <div class="space-y-6">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 px-6 py-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ __('Application Overview') }}</p>
                                    <h3 class="mt-2 text-xl font-semibold text-slate-900">{{ $application->program_name }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ $application->university->name }}</p>
                                </div>

                                <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                                    {{ str($application->status)->replace('_', ' ')->title() }}
                                </span>
                            </div>
                        </div>

                        <div class="grid gap-6 px-6 py-6 md:grid-cols-2">
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Intake Term') }}</p>
                                <p class="mt-1 text-sm text-slate-800">{{ $application->intake_term }}</p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Assigned Assistant') }}</p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ $application->assistant?->user?->name ?? __('Not assigned yet') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Submitted At') }}</p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ $application->submitted_at ?? __('Not submitted yet') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Created At') }}</p>
                                <p class="mt-1 text-sm text-slate-800">{{ $application->created_at->format('Y-m-d H:i') }}</p>
                            </div>

                            <div class="md:col-span-2">
                                <p class="text-sm font-medium text-slate-500">{{ __('Notes') }}</p>
                                <p class="mt-1 whitespace-pre-line text-sm text-slate-800">
                                    {{ $application->notes ?: __('No notes added.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-6 py-4">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ __('Documents') }}</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ __('Upload and review supporting files for this application.') }}
                                </p>
                            </div>

                            <a
                                href="{{ route('student.applications.documents.create', $application) }}"
                                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800"
                            >
                                {{ __('Upload Document') }}
                            </a>
                        </div>

                        <div class="divide-y divide-slate-200">
                            @forelse ($application->documents as $document)
                                <div class="flex items-center justify-between gap-4 px-6 py-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $document->document_type }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ $document->original_name }}</p>
                                    </div>

                                    <a
                                        href="{{ route('student.applications.documents.download', [$application, $document]) }}"
                                        class="text-sm font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                                    >
                                        {{ __('Download') }}
                                    </a>
                                </div>
                            @empty
                                <div class="px-6 py-8 text-center text-sm text-slate-500">
                                    {{ __('No documents uploaded for this application yet.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="app-soft-panel p-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Readiness Snapshot') }}</p>
                        <div class="mt-4 space-y-4">
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Status') }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ str($application->status)->replace('_', ' ')->title() }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Documents Uploaded') }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $application->documents->count() }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Assistant Support') }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $application->assistant ? __('Connected') : __('Pending') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="app-soft-panel p-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Next Step') }}</p>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            @if ($application->assistant)
                                {{ __('Use messaging and document uploads to keep your assistant updated as the application progresses.') }}
                            @else
                                {{ __('Keep your record complete so an assistant can pick it up quickly once assigned.') }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
