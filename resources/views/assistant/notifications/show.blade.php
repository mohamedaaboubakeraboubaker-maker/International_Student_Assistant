<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notification Details') }}
            </h2>

            <a
                href="{{ route('assistant.notifications.index') }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Notifications') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-slate-900">{{ $notification->title }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ str($notification->type)->replace('_', ' ')->title() }}</p>
                </div>

                <div class="space-y-6 px-6 py-6">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('Details') }}</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $notification->body }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('Created At') }}</p>
                        <p class="mt-1 text-sm text-slate-800">{{ $notification->created_at->format('Y-m-d H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
