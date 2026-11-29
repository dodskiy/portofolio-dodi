<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('portfolio.meta.title'))</title>
    <meta name="description" content="@yield('description', __('portfolio.meta.description'))">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', __('portfolio.meta.title'))">
    <meta property="og:description" content="@yield('description', __('portfolio.meta.description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="theme-color" content="#ffffff">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $profile = config('portfolio.profile');
        $personSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $profile['full_name'],
            'jobTitle' => $profile['headline'][app()->getLocale()] ?? 'Web & Mobile Developer',
            'url' => url('/'),
            'email' => 'mailto:'.$profile['email'],
            'sameAs' => array_values(array_filter([$profile['github_url'], $profile['linkedin_url']])),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Ternate',
                'addressRegion' => 'Maluku Utara',
                'addressCountry' => 'ID',
            ],
            'alumniOf' => [
                '@type' => 'CollegeOrUniversity',
                'name' => 'Universitas Khairun',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($personSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</head>
<body class="bg-white text-neutral-950 font-sans antialiased selection:bg-neutral-950 selection:text-white">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-neutral-950 focus:text-white focus:px-4 focus:py-2 focus:rounded-md focus:text-sm focus:font-semibold">
        Skip to content
    </a>

    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-neutral-200">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-neutral-950 font-bold tracking-tight text-base min-h-[44px]">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-neutral-950 text-xs font-mono font-bold bg-white text-neutral-950">
                    DK
                </span>
                <span>Dodipratama Krois</span>
            </a>

            <nav aria-label="Main Navigation" class="hidden md:flex items-center gap-6 text-sm font-medium text-neutral-700">
                <a href="{{ route('home') }}#tentang" class="hover:text-neutral-950 transition-colors py-2">{{ __('portfolio.nav.about') }}</a>
                <a href="{{ route('home') }}#keahlian" class="hover:text-neutral-950 transition-colors py-2">{{ __('portfolio.nav.skills') }}</a>
                <a href="{{ route('home') }}#pengalaman" class="hover:text-neutral-950 transition-colors py-2">{{ __('portfolio.nav.experience') }}</a>
                <a href="{{ route('projects.index') }}" class="hover:text-neutral-950 transition-colors py-2">{{ __('portfolio.nav.projects') }}</a>
                <a href="{{ route('home') }}#prestasi" class="hover:text-neutral-950 transition-colors py-2">{{ __('portfolio.nav.achievements') }}</a>
                <a href="{{ route('home') }}#kontak" class="hover:text-neutral-950 transition-colors py-2">{{ __('portfolio.nav.contact') }}</a>
            </nav>

            <div class="flex items-center gap-2">
                <div class="inline-flex items-center border border-neutral-300 rounded-md p-0.5 bg-white" role="group" aria-label="Language Switcher">
                    <a href="{{ route('locale.switch', 'id') }}"
                       class="px-2.5 py-1.5 text-xs font-semibold rounded transition-colors min-h-[34px] inline-flex items-center {{ app()->getLocale() === 'id' ? 'bg-neutral-950 text-white' : 'text-neutral-700 hover:text-neutral-950' }}">
                        ID
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="px-2.5 py-1.5 text-xs font-semibold rounded transition-colors min-h-[34px] inline-flex items-center {{ app()->getLocale() === 'en' ? 'bg-neutral-950 text-white' : 'text-neutral-700 hover:text-neutral-950' }}">
                        EN
                    </a>
                </div>

                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="{{ __('portfolio.nav.menu') }}"
                    class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-md border border-neutral-300 bg-white text-neutral-950 hover:border-neutral-950"
                >
                    <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="open" x-cloak class="md:hidden border-t border-neutral-200 bg-white px-5 py-4 space-y-1">
            <a @click="open = false" href="{{ route('home') }}#tentang" class="block py-2.5 text-sm font-medium text-neutral-950">{{ __('portfolio.nav.about') }}</a>
            <a @click="open = false" href="{{ route('home') }}#keahlian" class="block py-2.5 text-sm font-medium text-neutral-950">{{ __('portfolio.nav.skills') }}</a>
            <a @click="open = false" href="{{ route('home') }}#pengalaman" class="block py-2.5 text-sm font-medium text-neutral-950">{{ __('portfolio.nav.experience') }}</a>
            <a @click="open = false" href="{{ route('projects.index') }}" class="block py-2.5 text-sm font-medium text-neutral-950">{{ __('portfolio.nav.projects') }}</a>
            <a @click="open = false" href="{{ route('home') }}#prestasi" class="block py-2.5 text-sm font-medium text-neutral-950">{{ __('portfolio.nav.achievements') }}</a>
            <a @click="open = false" href="{{ route('home') }}#kontak" class="block py-2.5 text-sm font-medium text-neutral-950">{{ __('portfolio.nav.contact') }}</a>
        </div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="border-t border-neutral-200 bg-white mt-20">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-sm text-neutral-700">
            <div>
                <p class="font-semibold text-neutral-950">{{ $profile['full_name'] }}</p>
                <p class="mt-1">&copy; {{ date('Y') }} {{ __('portfolio.footer.rights') }} {{ __('portfolio.footer.built_with') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ $profile['github_url'] }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4 hover:text-neutral-950 py-1">GitHub</a>
                <a href="mailto:{{ $profile['email'] }}" class="underline underline-offset-4 hover:text-neutral-950 py-1">Email</a>
                <a href="https://wa.me/{{ $profile['whatsapp_number'] }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4 hover:text-neutral-950 py-1">WhatsApp</a>
                <a href="{{ route('cv.download') }}" class="underline underline-offset-4 hover:text-neutral-950 py-1">{{ __('portfolio.hero.cta_cv') }}</a>
            </div>
        </div>
    </footer>
</body>
</html>
