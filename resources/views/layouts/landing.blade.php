@php
    $rtlLocales = ['ar', 'he', 'fa', 'ur'];
    $isRtl      = in_array(app()->getLocale(), $rtlLocales);
@endphp
<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ $isRtl ? 'rtl' : 'ltr' }}"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">

    @if ($isRtl)
        <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700&display=swap" rel="stylesheet" />
    @else
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($isRtl)
    <style>
        /* RTL overrides — applied only when dir="rtl" is active */

        /* Base direction */
        body { font-family: 'Cairo', sans-serif; }

        /* Flip flex rows */
        [dir="rtl"] .nav-actions,
        [dir="rtl"] .footer-social,
        [dir="rtl"] .lang-btn { flex-direction: row-reverse; }

        /* Text alignment */
        [dir="rtl"] .offer-card h3,
        [dir="rtl"] .offer-card p,
        [dir="rtl"] .footer-col,
        [dir="rtl"] .faq-answer { text-align: right; }

        /* FAQ button inner layout */
        [dir="rtl"] .faq-btn { flex-direction: row-reverse; text-align: right; }

        /* Mobile nav */
        [dir="rtl"] .mobile-nav a { text-align: right; }

        /* Hero decorative blobs */
        [dir="rtl"] .blob-tl { left: auto; right: -6rem; }
        [dir="rtl"] .blob-br { right: auto; left: -6rem; }

        /* Margin start/end corrections */
        [dir="rtl"] .mobile-hamburger { margin-right: 0.25rem; margin-left: 0; }
    </style>
    @endif
</head>
<body class="{{ $isRtl ? 'font-[Cairo]' : 'font-sans' }} antialiased text-gray-900">

    @yield('content')

</body>
</html>
