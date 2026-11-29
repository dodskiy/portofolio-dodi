@extends('layouts.app')

@section('title', $project['title'][$locale].' — '.$profile['full_name'])
@section('description', $project['summary'][$locale])

@section('content')
    <article class="bg-[#0C0B0A]">
        <div class="max-w-4xl mx-auto px-5 sm:px-8 py-14 sm:py-20 space-y-10">
            <div class="space-y-4 border-b border-[#D4AF37]/15 pb-8">
                <a href="{{ route('projects.index') }}" class="text-xs font-mono text-[#D4AF37] hover:text-[#E5C158] transition-colors">
                    &larr; {{ __('portfolio.projects.back_to_list') }}
                </a>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold tracking-tight text-[#F5F2EB] leading-tight">
                    {{ $project['title'][$locale] }}
                </h1>
                <p class="text-base sm:text-lg text-[#A8A29E] leading-relaxed">
                    {{ $project['summary'][$locale] }}
                </p>

                <div class="grid sm:grid-cols-3 gap-4 pt-2">
                    <div class="card-surface rounded-lg p-4">
                        <p class="text-[11px] font-mono uppercase tracking-wider text-[#D4AF37]">{{ __('portfolio.projects.client_label') }}</p>
                        <p class="text-sm font-semibold text-[#F5F2EB] mt-1">{{ $project['client_or_org'] }}</p>
                    </div>
                    <div class="card-surface rounded-lg p-4">
                        <p class="text-[11px] font-mono uppercase tracking-wider text-[#D4AF37]">{{ __('portfolio.projects.year_label') }}</p>
                        <p class="text-sm font-semibold text-[#F5F2EB] mt-1 font-mono">{{ $project['year'] }}</p>
                    </div>
                    <div class="card-surface rounded-lg p-4">
                        <p class="text-[11px] font-mono uppercase tracking-wider text-[#D4AF37]">{{ __('portfolio.projects.category_label') }}</p>
                        <p class="text-sm font-semibold text-[#F5F2EB] mt-1">{{ $project['category_label'][$locale] }}</p>
                    </div>
                </div>
            </div>

            <div class="card-surface rounded-lg overflow-hidden">
                @include('partials.project-preview', ['project' => $project, 'locale' => $locale])
            </div>

            <div class="space-y-8">
                <section class="space-y-2">
                    <h2 class="font-serif text-xl font-bold text-[#F5F2EB]">{{ __('portfolio.projects.background_title') }}</h2>
                    <p class="text-base text-[#A8A29E] leading-relaxed">{{ $project['background'][$locale] }}</p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-xl font-bold text-[#F5F2EB]">{{ __('portfolio.projects.features_title') }}</h2>
                    <ul class="space-y-2 text-base text-[#A8A29E]">
                        @foreach ($project['features'][$locale] as $feature)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-2.5 w-1.5 h-1.5 rounded-full bg-[#D4AF37] shrink-0"></span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-xl font-bold text-[#F5F2EB]">{{ __('portfolio.projects.tech_label') }}</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($project['tech_stack'] as $tech)
                            <span class="px-3 py-1 text-xs font-mono border border-[#D4AF37]/25 rounded bg-[#141210] text-[#F5F2EB]">
                                {{ $tech }}
                            </span>
                        @endforeach
                    </div>
                </section>

                <section class="card-surface rounded-lg p-6 space-y-2">
                    <h2 class="font-serif text-lg font-bold text-[#E5C158]">{{ __('portfolio.projects.outcome_title') }}</h2>
                    <p class="text-base text-[#A8A29E] leading-relaxed">{{ $project['outcome'][$locale] }}</p>
                </section>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @if ($project['repo_url'])
                        <a href="{{ $project['repo_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-primary">
                            {{ __('portfolio.projects.open_repo') }}
                        </a>
                    @endif
                    @if ($project['demo_url'])
                        <a href="{{ $project['demo_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-secondary">
                            {{ __('portfolio.projects.open_demo') }}
                        </a>
                    @endif
                    <a href="{{ route('home') }}#kontak" class="btn-secondary">
                        {{ __('portfolio.hero.cta_contact') }}
                    </a>
                </div>
            </div>
        </div>
    </article>
@endsection
