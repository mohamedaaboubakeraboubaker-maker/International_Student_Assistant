<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Message') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Stay aligned with your assigned assistants and keep application conversations in one place.') }}
                </p>
            </div>

            <a
                href="{{ route('student.messages.create') }}"
                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800"
            >
                {{ __('New Message') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="app-soft-panel p-6">
                    <p class="text-sm font-medium text-slate-500">{{ __('Inbox') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $receivedMessages->count() }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Messages you have received from assistants.') }}</p>
                </div>

                <div class="app-soft-panel p-6">
                    <p class="text-sm font-medium text-slate-500">{{ __('Unread') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $receivedMessages->whereNull('read_at')->count() }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Messages that still need your attention.') }}</p>
                </div>

                <div class="app-soft-panel p-6">
                    <p class="text-sm font-medium text-slate-500">{{ __('Sent') }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $sentMessages->count() }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Messages you have already sent.') }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Inbox') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Open a message to review details and automatically mark it as read.') }}</p>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse ($receivedMessages as $message)
                        <a href="{{ route('student.messages.show', $message) }}" class="block px-6 py-4 transition hover:bg-slate-50">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $message->subject ?: __('New message') }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ __('From') }} {{ $message->sender->name }}</p>
                                    @if ($message->application)
                                        <p class="mt-1 text-xs uppercase tracking-[0.18em] text-slate-400">
                                            {{ $message->application->university->name }}
                                        </p>
                                    @endif
                                    <p class="mt-2 line-clamp-2 text-sm text-slate-700">{{ $message->body }}</p>
                                    {{-- <pre>{{ print_r($message->body, true) }}</pre> --}}
                                </div>

                                @if ($message->read_at === null)
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                        {{ __('Unread') }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">
                            {{ __('No received messages yet.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('Sent Messages') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Your sent conversation history with assigned assistants.') }}</p>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse ($sentMessages as $message)
                        <a href="{{ route('student.messages.show', $message) }}" class="block px-6 py-4 transition hover:bg-slate-50">
                            <p class="text-sm font-semibold text-slate-900">{{ $message->subject ?: __('New message') }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ __('To') }} {{ $message->receiver->name }}</p>
                            <p class="mt-2 line-clamp-2 text-sm text-slate-700">{{ $message->body }}</p>
                        </a>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">
                            {{ __('No sent messages yet.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
