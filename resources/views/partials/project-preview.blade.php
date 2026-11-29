<div class="border-b border-[#D4AF37]/15 bg-[#0C0B0A]/90 p-5">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-[#B91C1C]"></span>
            <span class="w-2 h-2 rounded-full bg-[#D4AF37]/70"></span>
            <span class="w-2 h-2 rounded-full bg-[#A8A29E]/40"></span>
        </div>
        <span class="text-[11px] font-mono uppercase tracking-wider text-[#D4AF37] border border-[#D4AF37]/30 px-2 py-0.5 rounded bg-[#141210]">
            {{ $project['category_label'][$locale] }} &middot; {{ $project['year'] }}
        </span>
    </div>

    @if ($project['slug'] === 'sistem-absensi-kpu-kota-ternate')
        <div class="border border-[#D4AF37]/20 rounded-md p-3 bg-[#141210] space-y-2 text-xs">
            <div class="flex items-center justify-between border-b border-white/10 pb-2">
                <span class="font-semibold text-[#F5F2EB]">Absensi Magang &mdash; KPU</span>
                <span class="font-mono text-[11px] px-1.5 py-0.5 border border-emerald-500/40 rounded text-emerald-400 bg-emerald-500/10">Hadir</span>
            </div>
            <div class="grid grid-cols-3 gap-2 text-[11px] text-[#A8A29E] pt-1">
                <div class="border border-white/10 rounded p-1.5 bg-[#0C0B0A]/60">
                    <span class="block text-[#A8A29E]/80">Masuk</span>
                    <span class="font-mono font-semibold text-[#F5F2EB]">08:00</span>
                </div>
                <div class="border border-white/10 rounded p-1.5 bg-[#0C0B0A]/60">
                    <span class="block text-[#A8A29E]/80">Pulang</span>
                    <span class="font-mono font-semibold text-[#F5F2EB]">16:30</span>
                </div>
                <div class="border border-white/10 rounded p-1.5 bg-[#0C0B0A]/60">
                    <span class="block text-[#A8A29E]/80">Rekap</span>
                    <span class="font-mono font-semibold text-[#D4AF37]">100%</span>
                </div>
            </div>
        </div>
    @elseif ($project['slug'] === 'aplikasi-absensi-magang-berdampak-goto')
        <div class="border border-[#D4AF37]/20 rounded-md p-3 bg-[#141210] flex items-center justify-between gap-3 text-xs">
            <div class="space-y-1">
                <span class="font-semibold text-[#F5F2EB] block">Kelurahan Goto Mobile</span>
                <span class="text-[11px] text-[#A8A29E] block">Magang Berdampak &middot; Tidore</span>
            </div>
            <div class="border border-[#D4AF37]/60 bg-[#B91C1C]/20 rounded px-2.5 py-1.5 font-mono text-[11px] font-semibold text-[#E5C158]">
                Check-In
            </div>
        </div>
    @elseif ($project['slug'] === 'aplikasi-bank-sampah-expo-informatika-8')
        <div class="border border-[#D4AF37]/20 rounded-md p-3 bg-[#141210] space-y-2 text-xs">
            <div class="flex items-center justify-between border-b border-white/10 pb-2">
                <span class="font-semibold text-[#F5F2EB]">Bank Sampah &mdash; Expo 8.0</span>
                <span class="font-mono text-[11px] px-1.5 py-0.5 border border-emerald-500/40 rounded text-emerald-400 bg-emerald-500/10">Eco App</span>
            </div>
            <div class="grid grid-cols-3 gap-2 text-[11px] text-[#A8A29E] pt-1">
                <div class="border border-white/10 rounded p-1.5 bg-[#0C0B0A]/60">
                    <span class="block text-[#A8A29E]/80">Setor</span>
                    <span class="font-mono font-semibold text-[#F5F2EB]">4.2 kg</span>
                </div>
                <div class="border border-white/10 rounded p-1.5 bg-[#0C0B0A]/60">
                    <span class="block text-[#A8A29E]/80">Poin</span>
                    <span class="font-mono font-semibold text-[#D4AF37]">1.250</span>
                </div>
                <div class="border border-white/10 rounded p-1.5 bg-[#0C0B0A]/60">
                    <span class="block text-[#A8A29E]/80">Stand</span>
                    <span class="font-mono font-semibold text-[#F5F2EB]">Mobile</span>
                </div>
            </div>
        </div>
    @elseif ($project['slug'] === 'laju-app-transportasi-on-demand')
        <div class="border border-[#D4AF37]/20 rounded-md p-3 bg-[#141210] space-y-2 text-xs">
            <div class="flex items-center justify-between border-b border-white/10 pb-2">
                <span class="font-semibold text-[#F5F2EB]">Laju-App &mdash; On-Demand</span>
                <span class="font-mono text-[11px] px-1.5 py-0.5 border border-[#D4AF37]/40 rounded text-[#E5C158] bg-[#B91C1C]/20">Active</span>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <span class="px-2 py-1 border border-white/10 rounded text-[11px] font-mono text-[#E5C158] bg-[#0C0B0A]/60">LajuRide</span>
                <span class="px-2 py-1 border border-white/10 rounded text-[11px] font-mono text-[#A8A29E] bg-[#0C0B0A]/60">LajuCar</span>
                <span class="px-2 py-1 border border-white/10 rounded text-[11px] font-mono text-[#A8A29E] bg-[#0C0B0A]/60">LajuSend</span>
            </div>
        </div>
    @else
        <div class="border border-[#D4AF37]/20 rounded-md p-3 bg-[#141210] space-y-2 text-xs">
            <div class="flex items-center justify-between">
                <span class="font-semibold text-[#F5F2EB]">Flutter Android Showcase</span>
                <span class="font-mono text-[11px] text-[#D4AF37]">Expo 2023&ndash;2025</span>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <span class="px-2 py-1 border border-white/10 rounded text-[11px] font-mono text-[#A8A29E] bg-[#0C0B0A]/60">UI Screen</span>
                <span class="px-2 py-1 border border-white/10 rounded text-[11px] font-mono text-[#A8A29E] bg-[#0C0B0A]/60">Navigation</span>
                <span class="px-2 py-1 border border-white/10 rounded text-[11px] font-mono text-[#A8A29E] bg-[#0C0B0A]/60">GitHub</span>
            </div>
        </div>
    @endif
</div>
