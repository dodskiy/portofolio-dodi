<div class="border-b border-neutral-200 bg-white p-5">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full border border-neutral-950"></span>
            <span class="w-2 h-2 rounded-full border border-neutral-400"></span>
            <span class="w-2 h-2 rounded-full border border-neutral-300"></span>
        </div>
        <span class="text-[11px] font-mono uppercase tracking-wider text-neutral-600 border border-neutral-200 px-2 py-0.5 rounded bg-white">
            {{ $project['category_label'][$locale] }} &middot; {{ $project['year'] }}
        </span>
    </div>

    @if ($project['slug'] === 'sistem-absensi-kpu-kota-ternate')
        <div class="border border-neutral-200 rounded-md p-3 bg-white space-y-2 text-xs">
            <div class="flex items-center justify-between border-b border-neutral-200 pb-2">
                <span class="font-semibold text-neutral-950">Absensi Magang &mdash; KPU</span>
                <span class="font-mono text-[11px] px-1.5 py-0.5 border border-neutral-950 rounded text-neutral-950">Hadir</span>
            </div>
            <div class="grid grid-cols-3 gap-2 text-[11px] text-neutral-700 pt-1">
                <div class="border border-neutral-200 rounded p-1.5">
                    <span class="block text-neutral-500">Masuk</span>
                    <span class="font-mono font-semibold text-neutral-950">08:00</span>
                </div>
                <div class="border border-neutral-200 rounded p-1.5">
                    <span class="block text-neutral-500">Pulang</span>
                    <span class="font-mono font-semibold text-neutral-950">16:30</span>
                </div>
                <div class="border border-neutral-200 rounded p-1.5">
                    <span class="block text-neutral-500">Rekap</span>
                    <span class="font-mono font-semibold text-neutral-950">100%</span>
                </div>
            </div>
        </div>
    @elseif ($project['slug'] === 'aplikasi-absensi-magang-berdampak-goto')
        <div class="border border-neutral-200 rounded-md p-3 bg-white flex items-center justify-between gap-3 text-xs">
            <div class="space-y-1">
                <span class="font-semibold text-neutral-950 block">Kelurahan Goto Mobile</span>
                <span class="text-[11px] text-neutral-600 block">Magang Berdampak &middot; Tidore</span>
            </div>
            <div class="border border-neutral-950 rounded px-2.5 py-1.5 font-mono text-[11px] font-semibold text-neutral-950">
                Check-In
            </div>
        </div>
    @else
        <div class="border border-neutral-200 rounded-md p-3 bg-white space-y-2 text-xs">
            <div class="flex items-center justify-between">
                <span class="font-semibold text-neutral-950">Flutter Android Showcase</span>
                <span class="font-mono text-[11px] text-neutral-600">Expo 2023&ndash;2025</span>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <span class="px-2 py-1 border border-neutral-200 rounded text-[11px] font-mono text-neutral-800">UI Screen</span>
                <span class="px-2 py-1 border border-neutral-200 rounded text-[11px] font-mono text-neutral-800">Navigation</span>
                <span class="px-2 py-1 border border-neutral-200 rounded text-[11px] font-mono text-neutral-800">GitHub</span>
            </div>
        </div>
    @endif
</div>
