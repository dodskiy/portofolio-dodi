@extends('layouts.app')

@section('title', __('portfolio.meta.title'))
@section('description', __('portfolio.meta.description'))

@section('content')
    {{-- Hero --}}
    <section class="border-b border-neutral-200 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-24 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                @if ($profile['is_available'])
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-neutral-300 bg-white text-xs font-medium text-neutral-950">
                        <span class="w-2 h-2 rounded-full bg-neutral-950"></span>
                        <span>{{ $profile['availability'][$locale] }}</span>
                    </div>
                @endif

                <div class="space-y-3">
                    <p class="text-sm font-mono uppercase tracking-wider text-neutral-600">
                        {{ __('portfolio.hero.location_label') }} {{ $profile['location'] }}
                    </p>
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-neutral-950 leading-[1.1]">
                        {{ $profile['full_name'] }}
                    </h1>
                    <p class="text-xl sm:text-2xl font-semibold text-neutral-800">
                        {{ $profile['headline'][$locale] }}
                    </p>
                </div>

                <p class="text-base sm:text-lg text-neutral-700 leading-relaxed max-w-2xl">
                    {{ $profile['tagline'][$locale] }}
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="#proyek" class="btn-primary">
                        {{ __('portfolio.hero.cta_projects') }}
                    </a>
                    <a href="{{ route('cv.download') }}" class="btn-secondary">
                        {{ __('portfolio.hero.cta_cv') }}
                    </a>
                    <a href="#kontak" class="btn-secondary">
                        {{ __('portfolio.hero.cta_contact') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="card-surface rounded-xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between border-b border-neutral-200 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg border border-neutral-950 bg-white flex items-center justify-center font-mono font-bold text-base text-neutral-950">
                                {{ $profile['initials'] }}
                            </div>
                            <div>
                                <p class="font-bold text-neutral-950">{{ $profile['full_name'] }}</p>
                                <p class="text-xs text-neutral-600">Universitas Khairun</p>
                            </div>
                        </div>
                        <a href="{{ $profile['github_url'] }}" target="_blank" rel="noopener noreferrer" class="text-xs font-mono underline underline-offset-4 text-neutral-950">
                            @dodskiy
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-4">
                        @foreach ($profile['facts'] as $fact)
                            <div class="border border-neutral-200 rounded-lg p-4 bg-white">
                                <p class="text-xl font-extrabold text-neutral-950 font-mono">{{ $fact['value'] }}</p>
                                <p class="text-xs text-neutral-700 mt-1">{{ $fact['label'][$locale] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tentang --}}
    <section id="tentang" class="border-b border-neutral-200 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-20 grid md:grid-cols-12 gap-8 items-start">
            <div class="md:col-span-4 space-y-2">
                <p class="text-xs font-mono uppercase tracking-wider text-neutral-600">{{ __('portfolio.sections.about_eyebrow') }}</p>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-950">{{ __('portfolio.sections.about_title') }}</h2>
            </div>
            <div class="md:col-span-8 space-y-6">
                <p class="text-base sm:text-lg text-neutral-800 leading-relaxed">
                    {{ $profile['bio'][$locale] }}
                </p>
                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="border border-neutral-200 rounded-lg p-4 bg-white">
                        <p class="text-xs font-mono uppercase text-neutral-500">Lokasi</p>
                        <p class="text-sm font-semibold text-neutral-950 mt-1">{{ $profile['location'] }}</p>
                    </div>
                    <div class="border border-neutral-200 rounded-lg p-4 bg-white">
                        <p class="text-xs font-mono uppercase text-neutral-500">Email</p>
                        <a href="mailto:{{ $profile['email'] }}" class="text-sm font-semibold text-neutral-950 mt-1 block truncate underline underline-offset-4">{{ $profile['email'] }}</a>
                    </div>
                    <div class="border border-neutral-200 rounded-lg p-4 bg-white">
                        <p class="text-xs font-mono uppercase text-neutral-500">GitHub</p>
                        <a href="{{ $profile['github_url'] }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-neutral-950 mt-1 block underline underline-offset-4">github.com/dodskiy</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Keahlian --}}
    <section id="keahlian" class="border-b border-neutral-200 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-20 space-y-10">
            <div class="space-y-2">
                <p class="text-xs font-mono uppercase tracking-wider text-neutral-600">{{ __('portfolio.sections.skills_eyebrow') }}</p>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-950">{{ __('portfolio.sections.skills_title') }}</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                @foreach ($skills as $group)
                    <div class="card-surface rounded-xl p-6 space-y-5">
                        <h3 class="text-base font-bold text-neutral-950 border-b border-neutral-200 pb-3">
                            {{ $group['title'][$locale] }}
                        </h3>
                        <div class="space-y-4">
                            @foreach ($group['items'] as $skill)
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-semibold text-neutral-950">{{ $skill['name'] }}</span>
                                        <span class="font-mono text-xs text-neutral-700">{{ $skill['level'] }}%</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-neutral-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-neutral-950 rounded-full" style="width: {{ $skill['level'] }}%"></div>
                                    </div>
                                    <p class="text-xs text-neutral-600">{{ $skill['note'][$locale] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pengalaman & Pendidikan --}}
    <section id="pengalaman" class="border-b border-neutral-200 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-20 grid lg:grid-cols-12 gap-10">
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-wider text-neutral-600">{{ __('portfolio.sections.experience_eyebrow') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-950">{{ __('portfolio.sections.experience_title') }}</h2>
                </div>

                <div class="space-y-4">
                    @foreach ($experiences as $exp)
                        <article class="card-surface rounded-xl p-6 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-mono px-2.5 py-1 border border-neutral-300 rounded bg-white text-neutral-950">
                                    {{ $exp['type'][$locale] }}
                                </span>
                                <span class="text-xs font-mono text-neutral-600">{{ $exp['period'][$locale] }}</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-neutral-950">{{ $exp['position'][$locale] }}</h3>
                                <p class="text-sm font-medium text-neutral-700">{{ $exp['organization'] }}</p>
                            </div>
                            <p class="text-sm text-neutral-700 leading-relaxed">{{ $exp['description'][$locale] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-wider text-neutral-600">{{ __('portfolio.sections.education_eyebrow') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-950">{{ __('portfolio.sections.education_title') }}</h2>
                </div>

                @foreach ($educations as $edu)
                    <article class="card-surface rounded-xl p-6 space-y-4">
                        <div class="space-y-1">
                            <span class="text-xs font-mono text-neutral-600">{{ $edu['period'][$locale] }}</span>
                            <h3 class="text-lg font-bold text-neutral-950">{{ $edu['institution'] }}</h3>
                            <p class="text-sm font-semibold text-neutral-800">{{ $edu['major'][$locale] }}</p>
                            <p class="text-xs text-neutral-600">{{ $edu['location'] }}</p>
                        </div>
                        <ul class="space-y-2 border-t border-neutral-200 pt-4 text-sm text-neutral-700">
                            @foreach ($edu['highlights'][$locale] as $item)
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-2 w-1.5 h-1.5 rounded-full bg-neutral-950 shrink-0"></span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Proyek Unggulan --}}
    <section id="proyek" x-data="{ filter: 'all' }" class="border-b border-neutral-200 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-20 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-wider text-neutral-600">{{ __('portfolio.sections.projects_eyebrow') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-950">{{ __('portfolio.sections.projects_title') }}</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="filter = 'all'"
                        :class="filter === 'all' ? 'bg-neutral-950 text-white border-neutral-950' : 'bg-white text-neutral-950 border-neutral-300 hover:border-neutral-950'"
                        class="px-4 py-2 text-xs font-semibold border rounded-md transition-colors min-h-[40px]">
                        {{ __('portfolio.projects.filter_all') }}
                    </button>
                    <button type="button" @click="filter = 'web'"
                        :class="filter === 'web' ? 'bg-neutral-950 text-white border-neutral-950' : 'bg-white text-neutral-950 border-neutral-300 hover:border-neutral-950'"
                        class="px-4 py-2 text-xs font-semibold border rounded-md transition-colors min-h-[40px]">
                        {{ __('portfolio.projects.filter_web') }}
                    </button>
                    <button type="button" @click="filter = 'mobile'"
                        :class="filter === 'mobile' ? 'bg-neutral-950 text-white border-neutral-950' : 'bg-white text-neutral-950 border-neutral-300 hover:border-neutral-950'"
                        class="px-4 py-2 text-xs font-semibold border rounded-md transition-colors min-h-[40px]">
                        {{ __('portfolio.projects.filter_mobile') }}
                    </button>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($projects as $project)
                    <article
                        x-show="filter === 'all' || filter === '{{ $project['category'] }}'"
                        class="card-surface rounded-xl overflow-hidden flex flex-col justify-between"
                    >
                        <div>
                            @include('partials.project-preview', ['project' => $project, 'locale' => $locale])
                            <div class="p-6 space-y-3">
                                <p class="text-xs font-mono text-neutral-600">{{ $project['client_or_org'] }}</p>
                                <h3 class="text-lg font-bold text-neutral-950 leading-snug">
                                    {{ $project['title'][$locale] }}
                                </h3>
                                <p class="text-sm text-neutral-700 leading-relaxed">
                                    {{ $project['summary'][$locale] }}
                                </p>
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach ($project['tech_stack'] as $tech)
                                        <span class="px-2 py-0.5 text-[11px] font-mono border border-neutral-200 rounded bg-white text-neutral-800">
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

    {{-- Prestasi & Organisasi --}}
    <section id="prestasi" class="border-b border-neutral-200 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-20 space-y-14">
            <div class="space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-wider text-neutral-600">{{ __('portfolio.sections.achievements_eyebrow') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-950">{{ __('portfolio.sections.achievements_title') }}</h2>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($achievements as $ach)
                        <article class="card-surface rounded-xl p-5 space-y-2.5">
                            <div class="flex items-center justify-between gap-2 text-xs font-mono text-neutral-600">
                                <span>{{ $ach['issuer'] }}</span>
                                <span class="px-2 py-0.5 border border-neutral-200 rounded text-neutral-950">{{ $ach['year'] }}</span>
                            </div>
                            <h3 class="text-base font-bold text-neutral-950 leading-snug">{{ $ach['title'][$locale] }}</h3>
                            <p class="text-sm text-neutral-700 leading-relaxed">{{ $ach['description'][$locale] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-wider text-neutral-600">{{ __('portfolio.sections.organizations_eyebrow') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-950">{{ __('portfolio.sections.organizations_title') }}</h2>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    @foreach ($organizations as $org)
                        <article class="card-surface rounded-xl p-6 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-mono text-neutral-600">{{ $org['period'][$locale] }}</span>
                            </div>
                            <h3 class="text-base font-bold text-neutral-950">{{ $org['role'][$locale] }}</h3>
                            <p class="text-sm font-medium text-neutral-800">{{ $org['organization'] }}</p>
                            <p class="text-sm text-neutral-700 leading-relaxed">{{ $org['description'][$locale] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Kontak --}}
    <section id="kontak" class="bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-20 grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-mono uppercase tracking-wider text-neutral-600">{{ __('portfolio.sections.contact_eyebrow') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-950">{{ __('portfolio.sections.contact_title') }}</h2>
                </div>
                <p class="text-sm sm:text-base text-neutral-700 leading-relaxed">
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
                <div class="card-surface rounded-xl p-6 sm:p-8">
                    @if (session('contact_success'))
                        <div class="mb-6 p-4 border border-neutral-950 rounded-lg bg-white text-sm font-medium text-neutral-950" role="status">
                            {{ session('contact_success') }}
                        </div>
                    @endif

                    @error('contact_limit')
                        <div class="mb-6 p-4 border border-neutral-950 rounded-lg bg-white text-sm font-medium text-neutral-950" role="alert">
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
                                <label for="name" class="block text-xs font-semibold text-neutral-950 mb-1.5">{{ __('portfolio.contact.name') }}</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    placeholder="{{ __('portfolio.contact.name_placeholder') }}"
                                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-white text-neutral-950 border border-neutral-300 rounded-lg focus:border-neutral-950 focus:outline-none">
                                @error('name')
                                    <p class="mt-1 text-xs text-neutral-950 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-semibold text-neutral-950 mb-1.5">{{ __('portfolio.contact.email') }}</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    placeholder="{{ __('portfolio.contact.email_placeholder') }}"
                                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-white text-neutral-950 border border-neutral-300 rounded-lg focus:border-neutral-950 focus:outline-none">
                                @error('email')
                                    <p class="mt-1 text-xs text-neutral-950 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-semibold text-neutral-950 mb-1.5">{{ __('portfolio.contact.subject') }}</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                                placeholder="{{ __('portfolio.contact.subject_placeholder') }}"
                                class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-white text-neutral-950 border border-neutral-300 rounded-lg focus:border-neutral-950 focus:outline-none">
                            @error('subject')
                                <p class="mt-1 text-xs text-neutral-950 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-semibold text-neutral-950 mb-1.5">{{ __('portfolio.contact.message') }}</label>
                            <textarea id="message" name="message" rows="5" required
                                placeholder="{{ __('portfolio.contact.message_placeholder') }}"
                                class="w-full px-3.5 py-2.5 text-sm bg-white text-neutral-950 border border-neutral-300 rounded-lg focus:border-neutral-950 focus:outline-none">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-neutral-950 font-medium">{{ $message }}</p>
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
