@extends('layouts.app')

@section('title', __('portfolio.meta.title'))
@section('description', __('portfolio.meta.description'))

@section('content')
    {{-- Hero: Dark Fantasy RPG Diorama --}}
    <section id="hero-section" class="relative min-h-[calc(100vh-4.5rem)] flex flex-col justify-between overflow-hidden border-b border-[#D4AF37]/20 bg-[#0C0B0A]">
        {{-- Parallax Key-Art Background --}}
        <div
            id="hero-bg-layer"
            class="absolute inset-0 bg-cover bg-center bg-no-repeat scale-[1.06] will-change-transform"
            style="background-image: url('{{ asset('images/hero-rpg-diorama.jpg') }}');"
            aria-hidden="true"
        ></div>

        {{-- Left-to-Right & Bottom Obsidian Vignette --}}
        <div class="hero-vignette absolute inset-0 pointer-events-none" aria-hidden="true"></div>

        {{-- Floating Golden Fireflies & Embers --}}
        <canvas id="hero-embers" class="absolute inset-0 w-full h-full pointer-events-none z-10" aria-hidden="true"></canvas>

        {{-- Main Hero Copy --}}
        <div class="relative z-20 max-w-7xl w-full mx-auto px-5 sm:px-8 pt-16 sm:pt-24 pb-12 flex-1 flex items-center">
            <div class="max-w-2xl space-y-6">
                @if ($profile['is_available'])
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full border border-[#D4AF37]/35 bg-[#141210]/80 backdrop-blur-sm text-xs font-mono tracking-wide text-[#E5C158]">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D4AF37] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#D4AF37]"></span>
                        </span>
                        <span>{{ $profile['availability'][$locale] }}</span>
                    </div>
                @endif

                <div class="space-y-3">
                    <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">
                        {{ $profile['location'] }} &middot; Web, 3D &amp; Game UI
                    </p>
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.5rem] font-bold text-[#F5F2EB] leading-[1.08] tracking-tight drop-shadow-[0_4px_24px_rgba(0,0,0,0.85)]">
                        {{ $profile['full_name'] }}:<br>
                        <span class="text-[#F5F2EB]/95">
                            {{ $locale === 'id' ? 'merangkai kode & dunia visual' : 'crafting code & visual worlds' }}
                        </span>
                    </h1>
                </div>

                <p class="text-base sm:text-lg text-[#F5F2EB]/80 leading-relaxed max-w-xl drop-shadow-[0_2px_10px_rgba(0,0,0,0.9)]">
                    {{ $profile['tagline'][$locale] }}
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    <a href="#proyek" class="btn-primary">
                        <span>{{ __('portfolio.hero.cta_projects') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="{{ route('cv.download') }}" class="btn-secondary">
                        {{ __('portfolio.hero.cta_cv') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Bottom 4-Column Stats Bar (matching reference layout) --}}
        <div class="relative z-20 max-w-7xl w-full mx-auto px-5 sm:px-8 pb-8 sm:pb-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 border-t border-white/15 pt-6">
                @foreach ($profile['facts'] as $fact)
                    <div class="space-y-1">
                        <p class="font-serif text-2xl sm:text-3xl font-bold text-[#F5F2EB] tracking-tight">
                            {{ $fact['value'] }}
                        </p>
                        <p class="text-xs text-[#A8A29E] leading-snug">
                            {{ $fact['label'][$locale] }}
                        </p>
                    </div>
                @endforeach
                <div class="space-y-1">
                    <p class="font-serif text-2xl sm:text-3xl font-bold text-[#D4AF37] tracking-tight">
                        Web &amp; 3D
                    </p>
                    <p class="text-xs text-[#A8A29E] leading-snug">
                        {{ $locale === 'id' ? 'Laravel, Flutter & Eksplorasi Game UI' : 'Laravel, Flutter & Game UI Craft' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Tentang (Character Lore) --}}
    <section id="tentang" class="border-b border-[#D4AF37]/15 bg-[#0C0B0A]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-24 grid md:grid-cols-12 gap-8 items-start">
            <div class="md:col-span-4 space-y-2">
                <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">{{ __('portfolio.sections.about_eyebrow') }}</p>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#F5F2EB]">{{ __('portfolio.sections.about_title') }}</h2>
            </div>
            <div class="md:col-span-8 space-y-6">
                <p class="text-base sm:text-lg text-[#F5F2EB]/85 leading-relaxed">
                    {{ $profile['bio'][$locale] }}
                </p>
                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="card-surface rounded-lg p-4">
                        <p class="text-[11px] font-mono uppercase tracking-wider text-[#D4AF37]">{{ $locale === 'id' ? 'Lokasi' : 'Location' }}</p>
                        <p class="text-sm font-semibold text-[#F5F2EB] mt-1">{{ $profile['location'] }}</p>
                    </div>
                    <div class="card-surface rounded-lg p-4">
                        <p class="text-[11px] font-mono uppercase tracking-wider text-[#D4AF37]">Email</p>
                        <a href="mailto:{{ $profile['email'] }}" class="text-sm font-semibold text-[#F5F2EB] mt-1 block truncate hover:text-[#E5C158] transition-colors">{{ $profile['email'] }}</a>
                    </div>
                    <div class="card-surface rounded-lg p-4">
                        <p class="text-[11px] font-mono uppercase tracking-wider text-[#D4AF37]">GitHub</p>
                        <a href="{{ $profile['github_url'] }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-[#F5F2EB] mt-1 block hover:text-[#E5C158] transition-colors">github.com/dodskiy</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Keahlian (Skill Tree) --}}
    <section id="keahlian" class="border-b border-[#D4AF37]/15 bg-[#110F0D]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-24 space-y-10">
            <div class="space-y-2">
                <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">{{ __('portfolio.sections.skills_eyebrow') }}</p>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#F5F2EB]">{{ __('portfolio.sections.skills_title') }}</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                @foreach ($skills as $group)
                    <div class="card-surface rounded-lg p-6 space-y-5">
                        <h3 class="font-display text-sm uppercase tracking-[0.14em] font-bold text-[#E5C158] border-b border-[#D4AF37]/15 pb-3">
                            {{ $group['title'][$locale] }}
                        </h3>
                        <div class="space-y-4">
                            @foreach ($group['items'] as $skill)
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-semibold text-[#F5F2EB]">{{ $skill['name'] }}</span>
                                        <span class="font-mono text-xs text-[#D4AF37]">LVL {{ $skill['level'] }}</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-[#0C0B0A] border border-white/10 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#B91C1C] to-[#D4AF37]" style="width: {{ $skill['level'] }}%"></div>
                                    </div>
                                    <p class="text-xs text-[#A8A29E]">{{ $skill['note'][$locale] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pengalaman & Pendidikan (Campaigns & Academy) --}}
    <section id="pengalaman" class="border-b border-[#D4AF37]/15 bg-[#0C0B0A]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-24 grid lg:grid-cols-12 gap-10">
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">{{ __('portfolio.sections.experience_eyebrow') }}</p>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#F5F2EB]">{{ __('portfolio.sections.experience_title') }}</h2>
                </div>

                <div class="space-y-4">
                    @foreach ($experiences as $exp)
                        <article class="card-surface rounded-lg p-6 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-mono uppercase tracking-wider px-2.5 py-1 border border-[#D4AF37]/30 rounded bg-[#0C0B0A] text-[#E5C158]">
                                    {{ $exp['type'][$locale] }}
                                </span>
                                <span class="text-xs font-mono text-[#A8A29E]">{{ $exp['period'][$locale] }}</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-[#F5F2EB]">{{ $exp['position'][$locale] }}</h3>
                                <p class="text-sm font-medium text-[#D4AF37]/90">{{ $exp['organization'] }}</p>
                            </div>
                            <p class="text-sm text-[#A8A29E] leading-relaxed">{{ $exp['description'][$locale] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">{{ __('portfolio.sections.education_eyebrow') }}</p>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#F5F2EB]">{{ __('portfolio.sections.education_title') }}</h2>
                </div>

                @foreach ($educations as $edu)
                    <article class="card-surface rounded-lg p-6 space-y-4">
                        <div class="space-y-1">
                            <span class="text-xs font-mono text-[#D4AF37]">{{ $edu['period'][$locale] }}</span>
                            <h3 class="text-lg font-bold text-[#F5F2EB]">{{ $edu['institution'] }}</h3>
                            <p class="text-sm font-semibold text-[#F5F2EB]/90">{{ $edu['major'][$locale] }}</p>
                            <p class="text-xs text-[#A8A29E]">{{ $edu['location'] }}</p>
                        </div>
                        <ul class="space-y-2 border-t border-[#D4AF37]/15 pt-4 text-sm text-[#A8A29E]">
                            @foreach ($edu['highlights'][$locale] as $item)
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-2 w-1.5 h-1.5 rounded-full bg-[#D4AF37] shrink-0"></span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Proyek Unggulan (Quest Log) --}}
    <section id="proyek" x-data="{ filter: 'all' }" class="border-b border-[#D4AF37]/15 bg-[#110F0D]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-24 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">{{ __('portfolio.sections.projects_eyebrow') }}</p>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#F5F2EB]">{{ __('portfolio.sections.projects_title') }}</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="filter = 'all'"
                        :class="filter === 'all' ? 'bg-[#B91C1C] text-[#F5F2EB] border-[#DC2626]' : 'bg-[#141210] text-[#A8A29E] border-[#D4AF37]/25 hover:border-[#D4AF37] hover:text-[#F5F2EB]'"
                        class="px-4 py-2 text-xs font-mono uppercase tracking-wider font-semibold border rounded transition-colors min-h-[40px]">
                        {{ __('portfolio.projects.filter_all') }}
                    </button>
                    <button type="button" @click="filter = 'web'"
                        :class="filter === 'web' ? 'bg-[#B91C1C] text-[#F5F2EB] border-[#DC2626]' : 'bg-[#141210] text-[#A8A29E] border-[#D4AF37]/25 hover:border-[#D4AF37] hover:text-[#F5F2EB]'"
                        class="px-4 py-2 text-xs font-mono uppercase tracking-wider font-semibold border rounded transition-colors min-h-[40px]">
                        {{ __('portfolio.projects.filter_web') }}
                    </button>
                    <button type="button" @click="filter = 'mobile'"
                        :class="filter === 'mobile' ? 'bg-[#B91C1C] text-[#F5F2EB] border-[#DC2626]' : 'bg-[#141210] text-[#A8A29E] border-[#D4AF37]/25 hover:border-[#D4AF37] hover:text-[#F5F2EB]'"
                        class="px-4 py-2 text-xs font-mono uppercase tracking-wider font-semibold border rounded transition-colors min-h-[40px]">
                        {{ __('portfolio.projects.filter_mobile') }}
                    </button>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($projects as $project)
                    <article
                        x-show="filter === 'all' || filter === '{{ $project['category'] }}'"
                        class="card-surface rounded-lg overflow-hidden flex flex-col justify-between"
                    >
                        <div>
                            @include('partials.project-preview', ['project' => $project, 'locale' => $locale])
                            <div class="p-6 space-y-3">
                                <p class="text-xs font-mono text-[#D4AF37]">{{ $project['client_or_org'] }}</p>
                                <h3 class="text-lg font-bold text-[#F5F2EB] leading-snug">
                                    {{ $project['title'][$locale] }}
                                </h3>
                                <p class="text-sm text-[#A8A29E] leading-relaxed">
                                    {{ $project['summary'][$locale] }}
                                </p>
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach ($project['tech_stack'] as $tech)
                                        <span class="px-2 py-0.5 text-[11px] font-mono border border-white/10 rounded bg-[#0C0B0A] text-[#F5F2EB]/85">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-2 flex items-center justify-between gap-3">
                            <a href="{{ route('projects.show', $project['slug']) }}" class="btn-primary w-full text-center">
                                {{ __('portfolio.projects.view_detail') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pt-2">
                <a href="{{ route('projects.index') }}" class="btn-secondary">
                    {{ __('portfolio.sections.projects_all') }}
                </a>
            </div>
        </div>
    </section>

    {{-- Prestasi & Organisasi (Trophies & Guilds) --}}
    <section id="prestasi" class="border-b border-[#D4AF37]/15 bg-[#0C0B0A]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-24 space-y-14">
            <div class="space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">{{ __('portfolio.sections.achievements_eyebrow') }}</p>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#F5F2EB]">{{ __('portfolio.sections.achievements_title') }}</h2>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($achievements as $ach)
                        <article class="card-surface rounded-lg p-5 space-y-2.5">
                            <div class="flex items-center justify-between gap-2 text-xs font-mono text-[#A8A29E]">
                                <span>{{ $ach['issuer'] }}</span>
                                <span class="px-2 py-0.5 border border-[#D4AF37]/30 rounded text-[#E5C158] bg-[#0C0B0A]">{{ $ach['year'] }}</span>
                            </div>
                            <h3 class="text-base font-bold text-[#F5F2EB] leading-snug">{{ $ach['title'][$locale] }}</h3>
                            <p class="text-sm text-[#A8A29E] leading-relaxed">{{ $ach['description'][$locale] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">{{ __('portfolio.sections.organizations_eyebrow') }}</p>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#F5F2EB]">{{ __('portfolio.sections.organizations_title') }}</h2>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    @foreach ($organizations as $org)
                        <article class="card-surface rounded-lg p-6 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-mono text-[#D4AF37]">{{ $org['period'][$locale] }}</span>
                            </div>
                            <h3 class="text-base font-bold text-[#F5F2EB]">{{ $org['role'][$locale] }}</h3>
                            <p class="text-sm font-medium text-[#F5F2EB]/85">{{ $org['organization'] }}</p>
                            <p class="text-sm text-[#A8A29E] leading-relaxed">{{ $org['description'][$locale] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Kontak --}}
    <section id="kontak" class="bg-[#110F0D]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-24 grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-[0.2em] text-[#D4AF37]">{{ __('portfolio.sections.contact_eyebrow') }}</p>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#F5F2EB]">{{ __('portfolio.sections.contact_title') }}</h2>
                </div>
                <p class="text-sm sm:text-base text-[#A8A29E] leading-relaxed">
                    {{ __('portfolio.sections.contact_subtitle') }}
                </p>

                <div class="space-y-3 pt-2">
                    <a href="https://wa.me/{{ $profile['whatsapp_number'] }}" target="_blank" rel="noopener noreferrer" class="btn-primary w-full">
                        {{ __('portfolio.contact.whatsapp_cta') }}
                    </a>
                    <a href="mailto:{{ $profile['email'] }}" class="btn-secondary w-full">
                        {{ __('portfolio.contact.email_cta') }} ({{ $profile['email'] }})
                    </a>
                    <a href="{{ $profile['github_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-secondary w-full">
                        {{ __('portfolio.contact.github_cta') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="card-surface rounded-lg p-6 sm:p-8">
                    @if (session('contact_success'))
                        <div class="mb-6 p-4 border border-[#D4AF37]/50 rounded bg-[#0C0B0A] text-sm font-medium text-[#E5C158]" role="status">
                            {{ session('contact_success') }}
                        </div>
                    @endif

                    @error('contact_limit')
                        <div class="mb-6 p-4 border border-[#DC2626] rounded bg-[#0C0B0A] text-sm font-medium text-red-400" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                        @csrf

                        {{-- Honeypot anti-spam --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs font-mono uppercase tracking-wider text-[#D4AF37] mb-1.5">{{ __('portfolio.contact.name') }}</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    placeholder="{{ __('portfolio.contact.name_placeholder') }}"
                                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#0C0B0A] text-[#F5F2EB] placeholder:text-[#A8A29E]/50 border border-[#D4AF37]/25 rounded focus:border-[#D4AF37] focus:outline-none">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-mono uppercase tracking-wider text-[#D4AF37] mb-1.5">{{ __('portfolio.contact.email') }}</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    placeholder="{{ __('portfolio.contact.email_placeholder') }}"
                                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#0C0B0A] text-[#F5F2EB] placeholder:text-[#A8A29E]/50 border border-[#D4AF37]/25 rounded focus:border-[#D4AF37] focus:outline-none">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-mono uppercase tracking-wider text-[#D4AF37] mb-1.5">{{ __('portfolio.contact.subject') }}</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                                placeholder="{{ __('portfolio.contact.subject_placeholder') }}"
                                class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#0C0B0A] text-[#F5F2EB] placeholder:text-[#A8A29E]/50 border border-[#D4AF37]/25 rounded focus:border-[#D4AF37] focus:outline-none">
                            @error('subject')
                                <p class="mt-1 text-xs text-red-400 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-mono uppercase tracking-wider text-[#D4AF37] mb-1.5">{{ __('portfolio.contact.message') }}</label>
                            <textarea id="message" name="message" rows="5" required
                                placeholder="{{ __('portfolio.contact.message_placeholder') }}"
                                class="w-full px-3.5 py-2.5 text-sm bg-[#0C0B0A] text-[#F5F2EB] placeholder:text-[#A8A29E]/50 border border-[#D4AF37]/25 rounded focus:border-[#D4AF37] focus:outline-none">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-400 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary w-full sm:w-auto">
                            {{ __('portfolio.contact.submit') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
