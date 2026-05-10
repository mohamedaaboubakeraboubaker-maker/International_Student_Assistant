<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('New Message') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Send a structured message to one of your assigned assistants and optionally connect it to an application.') }}
                </p>
            </div>

            <a
                href="{{ route('student.messages.index') }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Messages') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[1.7fr_0.9fr]">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Compose Message') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ __('Send a message to one of your assigned assistants.') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('student.messages.store') }}" class="space-y-6 px-6 py-6">
                        @csrf

                        <div class="space-y-6">
                            <div>
                                <x-input-label for="receiver_id" :value="__('Assistant')" />
                                <select
                                    id="receiver_id"
                                    name="receiver_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">{{ __('Select an assistant') }}</option>
                                    @foreach ($recipients as $recipient)
                                        <option value="{{ $recipient->id }}" @selected(old('receiver_id', $selectedReceiverId) == $recipient->id)>
                                            {{ $recipient->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('receiver_id')" />
                            </div>

                            <div>
                                <x-input-label for="application_id" :value="__('Application (Optional)')" />
                                <select
                                    id="application_id"
                                    name="application_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">{{ __('No application link') }}</option>
                                    @foreach ($applications as $application)
                                        <option value="{{ $application->id }}" @selected(old('application_id', $selectedApplicationId) == $application->id)>
                                            {{ $application->program_name }} - {{ $application->university->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('application_id')" />
                            </div>

                            <div>
                                <x-input-label for="subject" :value="__('Subject')" />
                                <x-text-input
                                    id="subject"
                                    name="subject"
                                    type="text"
                                    class="mt-1 block w-full"
                                    :value="old('subject')"
                                />
                                <x-input-error class="mt-2" :messages="$errors->get('subject')" />
                            </div>

                            <div>
                                <x-input-label for="body" :value="__('Message')" />
                                <textarea
                                    id="body"
                                    name="body"
                                    rows="6"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >{{ old('body') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('body')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Send Message') }}</x-primary-button>
                        </div>
                    </form>
                </div>

                <div class="space-y-6">
                    <div class="app-soft-panel p-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Message Tips') }}</p>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            <li>{{ __('Use the subject to make the message easier to find later.') }}</li>
                            <li>{{ __('Link the message to an application when the topic is specific.') }}</li>
                            <li>{{ __('Explain exactly what you need so your assistant can respond faster.') }}</li>
                        </ul>
                    </div>

                    <div class="app-soft-panel p-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Why Link an Application?') }}</p>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            {{ __('Application-linked messages make it easier to keep conversations, status updates, and uploaded documents aligned.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
