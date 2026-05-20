<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Supported locales.
     */
    protected array $supported = [
        'en', 'tr', 'ar', 'de', 'es', 'fr', 'it', 'ja',
        'ko', 'nl', 'pl', 'pt', 'ro', 'ru', 'th', 'vi',
        'id', 'zh-TW', 'zh-CN',
    ];

    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, $this->supported)) {
            Session::put('locale', $locale);
        }

        return redirect()->back()->withHeaders([
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }
}
