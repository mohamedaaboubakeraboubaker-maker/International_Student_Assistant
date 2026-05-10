<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Message Details') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Review the message clearly, keep the student context visible, and respond from the right application thread.') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('assistant.messages.create', ['application_id' => $message->application_id]) }}"
                    class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800"
                >
                    {{ __('New Message') }}
                </a>
                <a
                    href="{{ route('assistant.messages.index') }}"
                    class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
                >
                    {{ __('Back to Messages') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status') === 'message-sent')
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm font-medium text-emerald-700">
                    {{ __('Message sent successfully.') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[1.6fr_0.95fr]">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-lg font-semibold text-slate-900">{{ $message->subject ?: __('New message') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ __('From') }} {{ $message->sender->name }} {{ __('to') }} {{ $message->receiver->name }}
                        </p>
                    </div>

                    <div class="space-y-6 px-6 py-6">
                        @if ($message->application)
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Linked Application') }}</p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ $message->application->program_name }} - {{ $message->application->university->name }}
                                </p>
                            </div>
                        @endif

                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Message') }}</p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-800">{{ $message->body }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Sent At') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $message->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="app-soft-panel p-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Conversation Snapshot') }}</p>
                        <div class="mt-4 space-y-4">
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Sender') }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $message->sender->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Receiver') }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $message->receiver->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ __('Linked') }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $message->application ? __('Application Context') : __('General Message') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
