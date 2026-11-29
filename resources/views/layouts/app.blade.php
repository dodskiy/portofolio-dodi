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
    <meta name="theme-color" content="#0C0B0A">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=JetBrains+Mono:wght@400;500&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $profile = config('portfolio.profile');
        $personSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $profile['full_name'],
            'jobTitle' => $profile['headline'][app()->getLocale()] ?? 'Web & Game UI Developer',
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
<body class="bg-[#0C0B0A] text-[#F5F2EB] font-sans antialiased selection:bg-[#B91C1C] selection:text-[#F5F2EB]">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-[#B91C1C] focus:text-[#F5F2EB] focus:px-4 focus:py-2 focus:rounded focus:text-sm focus:font-semibold">
        Skip to content
    </a>

    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-[#0C0B0A]/85 backdrop-blur-md border-b border-[#D4AF37]/15">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-16 sm:h-18 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-[#F5F2EB] min-h-[44px] group">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-[#D4AF37]/70 bg-[#141210] text-xs font-display font-bold text-[#D4AF37] shadow-[0_0_12px_rgba(212,175,55,0.2)] group-hover:border-[#E5C158] transition-colors">
                    DK
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="font-display text-sm font-bold tracking-[0.12em] uppercase text-[#F5F2EB]">
                        {{ $profile['full_name'] }}
                    </span>
                    <span class="text-[10px] font-mono tracking-[0.18em] uppercase text-[#D4AF37]/85">
                        Web &amp; Game UI Architect
                    </span>
                </span>
            </a>

            <nav aria-label="Main Navigation" class="hidden lg:flex items-center gap-7 text-xs font-semibold uppercase tracking-[0.14em] text-[#A8A29E]">
                <a href="{{ route('home') }}" class="hover:text-[#F5F2EB] transition-colors py-2 {{ request()->routeIs('home') ? 'text-[#F5F2EB] border-b border-[#D4AF37]' : '' }}">
                    {{ app()->getLocale() === 'id' ? 'Beranda' : 'Home' }}
                </a>
                <a href="{{ route('home') }}#tentang" class="hover:text-[#F5F2EB] transition-colors py-2">{{ __('portfolio.nav.about') }}</a>
                <a href="{{ route('home') }}#keahlian" class="hover:text-[#F5F2EB] transition-colors py-2">{{ __('portfolio.nav.skills') }}</a>
                <a href="{{ route('projects.index') }}" class="hover:text-[#F5F2EB] transition-colors py-2 {{ request()->routeIs('projects.*') ? 'text-[#F5F2EB] border-b border-[#D4AF37]' : '' }}">
                    {{ __('portfolio.nav.projects') }}
                </a>
                <a href="{{ route('home') }}#prestasi" class="hover:text-[#F5F2EB] transition-colors py-2">{{ __('portfolio.nav.achievements') }}</a>
                <a href="{{ route('home') }}#kontak" class="hover:text-[#F5F2EB] transition-colors py-2">{{ __('portfolio.nav.contact') }}</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <div class="inline-flex items-center border border-[#D4AF37]/30 rounded p-0.5 bg-[#141210]" role="group" aria-label="Language Switcher">
                    <a href="{{ route('locale.switch', 'id') }}"
                       class="px-2.5 py-1 text-[11px] font-mono font-semibold rounded transition-colors min-h-[32px] inline-flex items-center {{ app()->getLocale() === 'id' ? 'bg-[#B91C1C] text-[#F5F2EB]' : 'text-[#A8A29E] hover:text-[#F5F2EB]' }}">
                        ID
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="px-2.5 py-1 text-[11px] font-mono font-semibold rounded transition-colors min-h-[32px] inline-flex items-center {{ app()->getLocale() === 'en' ? 'bg-[#B91C1C] text-[#F5F2EB]' : 'text-[#A8A29E] hover:text-[#F5F2EB]' }}">
                        EN
                    </a>
                </div>

                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="{{ __('portfolio.nav.menu') }}"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded border border-[#D4AF37]/30 bg-[#141210] text-[#F5F2EB] hover:border-[#D4AF37]"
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

        <div x-show="open" x-cloak class="lg:hidden border-t border-[#D4AF37]/15 bg-[#141210] px-5 py-4 space-y-1">
            <a @click="open = false" href="{{ route('home') }}" class="block py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-[#F5F2EB]">{{ app()->getLocale() === 'id' ? 'Beranda' : 'Home' }}</a>
            <a @click="open = false" href="{{ route('home') }}#tentang" class="block py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-[#A8A29E] hover:text-[#F5F2EB]">{{ __('portfolio.nav.about') }}</a>
            <a @click="open = false" href="{{ route('home') }}#keahlian" class="block py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-[#A8A29E] hover:text-[#F5F2EB]">{{ __('portfolio.nav.skills') }}</a>
            <a @click="open = false" href="{{ route('projects.index') }}" class="block py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-[#A8A29E] hover:text-[#F5F2EB]">{{ __('portfolio.nav.projects') }}</a>
            <a @click="open = false" href="{{ route('home') }}#prestasi" class="block py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-[#A8A29E] hover:text-[#F5F2EB]">{{ __('portfolio.nav.achievements') }}</a>
            <a @click="open = false" href="{{ route('home') }}#kontak" class="block py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-[#A8A29E] hover:text-[#F5F2EB]">{{ __('portfolio.nav.contact') }}</a>
        </div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="border-t border-[#D4AF37]/15 bg-[#0C0B0A] mt-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-sm text-[#A8A29E]">
            <div>
                <p class="font-display font-semibold tracking-wider text-[#F5F2EB]">{{ $profile['full_name'] }}</p>
                <p class="mt-1 text-xs">&copy; {{ date('Y') }} {{ __('portfolio.footer.rights') }} {{ __('portfolio.footer.built_with') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-5 text-xs font-mono uppercase tracking-wider">
                <a href="{{ $profile['github_url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#D4AF37] transition-colors py-1">GitHub</a>
                <a href="mailto:{{ $profile['email'] }}" class="hover:text-[#D4AF37] transition-colors py-1">Email</a>
                <a href="https://wa.me/{{ $profile['whatsapp_number'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#D4AF37] transition-colors py-1">WhatsApp</a>
                <a href="{{ route('cv.download') }}" class="text-[#D4AF37] hover:text-[#E5C158] transition-colors py-1">{{ __('portfolio.hero.cta_cv') }}</a>
            </div>
        </div>
    </footer>
</body>
</html>
