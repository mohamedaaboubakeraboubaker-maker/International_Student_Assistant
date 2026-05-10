<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div class="w-full max-w-xs">
                            <x-input-label for="role" :value="__('Filter By Role')" />
                            <select
                                id="role"
                                name="role"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">{{ __('All Roles') }}</option>
                                @foreach ($roleOptions as $roleOption)
                                    <option value="{{ $roleOption }}" @selected($selectedRole === $roleOption)>
                                        {{ str($roleOption)->title() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>{{ __('Apply Filter') }}</x-primary-button>
                            <a
                                href="{{ route('admin.users.index') }}"
                                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
                            >
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Name') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Email') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Role') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Profile Status') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $user->email }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ str($user->role)->title() }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        @if ($user->isStudent())
                                            {{ $user->student ? __('Student Profile Ready') : __('Student Profile Missing') }}
                                        @elseif ($user->isAssistant())
                                            {{ $user->assistant ? __('Assistant Profile Ready') : __('Assistant Profile Missing') }}
                                        @else
                                            {{ __('Admin Account') }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a
                                            href="{{ route('admin.users.show', $user) }}"
                                            class="font-medium text-slate-900 underline decoration-slate-300 underline-offset-4"
                                        >
                                            {{ __('View') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                        {{ __('No users found for the current filter.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
