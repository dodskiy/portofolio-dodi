@extends('layouts.app')

@section('title', __('portfolio.projects.catalog_title').' — '.$profile['full_name'])
@section('description', __('portfolio.projects.catalog_subtitle'))

@section('content')
    <section class="bg-[#0C0B0A]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-14 sm:py-20 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#D4AF37]/15 pb-8">
                <div class="space-y-2">
                    <a href="{{ route('home') }}" class="text-xs font-mono text-[#D4AF37] hover:text-[#E5C158] transition-colors">
                        &larr; {{ __('portfolio.projects.back_to_home') }}
                    </a>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold tracking-tight text-[#F5F2EB]">
                        {{ __('portfolio.projects.catalog_title') }}
                    </h1>
                    <p class="text-sm sm:text-base text-[#A8A29E] max-w-2xl">
                        {{ __('portfolio.projects.catalog_subtitle') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('projects.index') }}"
                       class="px-4 py-2 text-xs font-mono uppercase tracking-wider font-semibold border rounded min-h-[40px] inline-flex items-center {{ !$activeCategory ? 'bg-[#B91C1C] text-[#F5F2EB] border-[#DC2626]' : 'bg-[#141210] text-[#A8A29E] border-[#D4AF37]/25 hover:border-[#D4AF37] hover:text-[#F5F2EB]' }}">
                        {{ __('portfolio.projects.filter_all') }}
                    </a>
                    <a href="{{ route('projects.index', ['kategori' => 'web']) }}"
                       class="px-4 py-2 text-xs font-mono uppercase tracking-wider font-semibold border rounded min-h-[40px] inline-flex items-center {{ $activeCategory === 'web' ? 'bg-[#B91C1C] text-[#F5F2EB] border-[#DC2626]' : 'bg-[#141210] text-[#A8A29E] border-[#D4AF37]/25 hover:border-[#D4AF37] hover:text-[#F5F2EB]' }}">
                        {{ __('portfolio.projects.filter_web') }}
                    </a>
                    <a href="{{ route('projects.index', ['kategori' => 'mobile']) }}"
                       class="px-4 py-2 text-xs font-mono uppercase tracking-wider font-semibold border rounded min-h-[40px] inline-flex items-center {{ $activeCategory === 'mobile' ? 'bg-[#B91C1C] text-[#F5F2EB] border-[#DC2626]' : 'bg-[#141210] text-[#A8A29E] border-[#D4AF37]/25 hover:border-[#D4AF37] hover:text-[#F5F2EB]' }}">
                        {{ __('portfolio.projects.filter_mobile') }}
                    </a>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($projects as $project)
                    <article class="card-surface rounded-lg overflow-hidden flex flex-col justify-between">
                        <div>
                            @include('partials.project-preview', ['project' => $project, 'locale' => $locale])
                            <div class="p-6 space-y-3">
                                <p class="text-xs font-mono text-[#D4AF37]">{{ $project['client_or_org'] }}</p>
                                <h2 class="text-lg font-bold text-[#F5F2EB] leading-snug">
                                    {{ $project['title'][$locale] }}
                                </h2>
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

                        <div class="px-6 pb-6 pt-2">
                            <a href="{{ route('projects.show', $project['slug']) }}" class="btn-primary w-full">
                                {{ __('portfolio.projects.view_detail') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
