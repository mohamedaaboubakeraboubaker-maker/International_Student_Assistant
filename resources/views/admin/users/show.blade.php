<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Details') }}
            </h2>

            <a
                href="{{ route('admin.users.index') }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                {{ __('Back to Users') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-slate-900">{{ $user->name }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
                </div>

                <div class="grid gap-6 px-6 py-6 md:grid-cols-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('Role') }}</p>
                        <p class="mt-1 text-sm text-slate-800">{{ str($user->role)->title() }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('Sent Messages') }}</p>
                        <p class="mt-1 text-sm text-slate-800">{{ $user->sentMessages->count() }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ __('Notifications') }}</p>
                        <p class="mt-1 text-sm text-slate-800">{{ $user->notifications->count() }}</p>
                    </div>
                </div>
            </div>

            @if ($user->isStudent() && $user->student)
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Student Profile') }}</h3>
                    </div>

                    <div class="grid gap-6 px-6 py-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Nationality') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $user->student->nationality ?: __('Not set') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Current Country') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $user->student->current_country ?: __('Not set') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Applications') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $user->student->applications->count() }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Assignments') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $user->student->assignments->count() }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if ($user->isAssistant() && $user->assistant)
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ __('Assistant Profile') }}</h3>
                    </div>

                    <div class="grid gap-6 px-6 py-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Specialization') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $user->assistant->specialization ?: __('Not set') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Years of Experience') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $user->assistant->years_of_experience ?? __('Not set') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Managed Applications') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $user->assistant->applications->count() }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('Assignments') }}</p>
                            <p class="mt-1 text-sm text-slate-800">{{ $user->assistant->assignments->count() }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
