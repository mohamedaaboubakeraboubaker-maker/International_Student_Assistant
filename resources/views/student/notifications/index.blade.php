<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notifications') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('All Notifications') }}</h3>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse ($notifications as $notification)
                        <a href="{{ route('student.notifications.show', $notification) }}" class="block px-6 py-4 transition hover:bg-slate-50">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $notification->title }}</p>
                                    <p class="mt-1 text-sm text-slate-700">{{ $notification->body }}</p>
                                </div>

                                @if ($notification->read_at === null)
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                        {{ __('Unread') }}
                                    </span>
                                
                                @elseif ($notification->read_at !== null) 
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                        {{ __('read') }}
                                    </span>
                                @endif
                                
                            </div>
                        </a>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">
                            {{ __('No notifications yet.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
