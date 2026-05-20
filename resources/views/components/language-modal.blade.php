{{-- Language selector modal --}}
{{-- Usage: @include('components.language-modal') --}}

@php
    $languages = [
        ['code' => 'en',    'label' => 'English'],
        ['code' => 'it',    'label' => 'Italiano'],
        ['code' => 'ro',    'label' => 'Română'],
        ['code' => 'zh-TW', 'label' => '中文(繁體)'],
        ['code' => 'ar',    'label' => 'العربية'],
        ['code' => 'ja',    'label' => '日本語'],
        ['code' => 'ru',    'label' => 'Русский'],
        ['code' => 'de',    'label' => 'Deutsch'],
        ['code' => 'ko',    'label' => '한국어'],
        ['code' => 'th',    'label' => 'ภาษาไทย'],
        ['code' => 'es',    'label' => 'Español'],
        ['code' => 'nl',    'label' => 'Nederlands'],
        ['code' => 'tr',    'label' => 'Türkçe'],
        ['code' => 'fr',    'label' => 'Français'],
        ['code' => 'pl',    'label' => 'Polski'],
        ['code' => 'vi',    'label' => 'Tiếng Việt'],
        ['code' => 'id',    'label' => 'Bahasa Indonesia'],
        ['code' => 'pt',    'label' => 'Português'],
        ['code' => 'zh-CN', 'label' => '中文(简体)'],
    ];
    $currentLocale = app()->getLocale();
@endphp

{{-- Overlay --}}
<div
    x-show="langOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    @click.self="langOpen = false"
>
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>

    {{-- Modal card --}}
    <div
        x-show="langOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 z-10"
    >
        {{-- Header --}}
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ __('messages.lang_modal_title') }}
            </h2>
            <button
                @click="langOpen = false"
                class="text-gray-400 hover:text-gray-600 transition-colors"
                aria-label="Close"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Language grid — each button submits a hidden form --}}
        <div class="grid grid-cols-4 gap-x-4 gap-y-3">
            @foreach ($languages as $lang)
                <form method="POST" action="{{ route('language.switch', $lang['code']) }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full text-left text-sm px-2 py-1 rounded-lg transition-colors
                               {{ $currentLocale === $lang['code']
                                    ? 'border border-gray-300 bg-white shadow-sm text-gray-900 font-semibold'
                                    : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}"
                    >
                        {{ $lang['label'] }}
                    </button>
                </form>
            @endforeach
        </div>
    </div>
</div>
