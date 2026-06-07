<div>
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="font-heading text-xl font-bold text-on-surface">Laporan Statistik</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Ringkasan performa perpustakaan Pustanova.</p>
        </div>
        {{-- Period Switcher --}}
        <div class="flex gap-1.5 bg-surface-container rounded-xl p-1">
            @foreach (['week' => '7 Hari', 'month' => 'Bulan Ini', 'year' => 'Tahun Ini'] as $val => $lbl)
                <button wire:click="$set('period', '{{ $val }}')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors
                        {{ $period === $val
                            ? 'bg-surface-container-lowest text-accent shadow-sm'
                            : 'text-on-surface-variant hover:text-on-surface' }}">
                    {{ $lbl }}
                </button>
            @endforeach
        </div>
    </div>

    @php $s = $this->summaryStats; @endphp

    {{-- ───── ROW 1: Summary Stats ───── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Koleksi --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">Koleksi</p>
                <div class="w-8 h-8 rounded-lg bg-accent/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-heading font-bold text-on-surface">{{ $s['total_books'] }}</p>
            <div class="flex gap-3 mt-1">
                <span class="text-xs text-neutral">{{ $s['total_physical'] }} Fisik</span>
                <span class="text-xs text-info">{{ $s['total_ebooks'] }} E-Book</span>
            </div>
        </div>

        {{-- Anggota --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">Anggota</p>
                <div class="w-8 h-8 rounded-lg bg-success-light flex items-center justify-center">
                    <svg class="w-4 h-4 text-success" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-heading font-bold text-on-surface">{{ $s['total_members'] }}</p>
            <div class="flex gap-3 mt-1">
                <span class="text-xs text-success">{{ $s['active_members'] }} aktif</span>
                @if ($s['blocked_members'] > 0)
                    <span class="text-xs text-error">{{ $s['blocked_members'] }} blokir</span>
                @endif
            </div>
        </div>

        {{-- Pinjaman Periode --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">Peminjaman</p>
                <div class="w-8 h-8 rounded-lg bg-primary-fixed/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-primary-container" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-heading font-bold text-on-surface">{{ $s['loans_this_period'] }}</p>
            <div class="flex gap-3 mt-1">
                <span class="text-xs text-info">{{ $s['active_loans'] }} aktif</span>
                @if ($s['overdue_loans'] > 0)
                    <span class="text-xs text-error">{{ $s['overdue_loans'] }} terlambat</span>
                @endif
            </div>
        </div>

        {{-- Denda --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">Denda</p>
                <div class="w-8 h-8 rounded-lg bg-warning/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-warning" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-heading font-bold text-on-surface">
                Rp {{ number_format($s['collected_fines'], 0, ',', '.') }}
            </p>
            <div class="flex gap-3 mt-1">
                <span class="text-xs text-success">Lunas: Rp {{ number_format($s['collected_fines'], 0, ',', '.') }}</span>
                @if ($s['unpaid_fines'] > 0)
                    <span class="text-xs text-error">Blm: Rp {{ number_format($s['unpaid_fines'], 0, ',', '.') }}</span>
                @endif
            </div>
        </div>
    </div>

    {{-- ───── ROW 2: Loan Trend Chart (Pure CSS) + Top Books ───── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

        {{-- Loan Trend Bar Chart --}}
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
            <h2 class="font-heading text-sm font-semibold text-on-surface mb-1">Tren Peminjaman</h2>
            <p class="text-xs text-on-surface-variant mb-4">
                {{ $period === 'week' ? '7 hari terakhir' : ($period === 'month' ? 'Bulan ini per hari' : '12 bulan terakhir') }}
            </p>

            @php
                $trend  = $this->loanTrend;
                $trendVals = array_column($trend, 'value');
                $maxVal = !empty($trendVals) ? max($trendVals) : 0;
                $maxVal = max($maxVal, 1);
            @endphp

            {{-- Bar Chart --}}
            <div class="flex items-end gap-1 h-36 w-full overflow-x-auto pb-1">
                @foreach ($trend as $point)
                    @php
                        $height = $maxVal > 0 ? round(($point['value'] / $maxVal) * 100) : 0;
                    @endphp
                    <div class="flex flex-col items-center gap-1 flex-1 min-w-[18px] group cursor-default relative">
                        {{-- Tooltip --}}
                        <div class="absolute bottom-full mb-8 left-1/2 -translate-x-1/2 bg-primary text-white text-[9px] font-semibold px-1.5 py-0.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10">
                            {{ $point['value'] }}
                        </div>
                        {{-- Bar --}}
                        <div class="w-full rounded-t-sm transition-all duration-300
                            {{ $point['value'] === 0 ? 'bg-surface-container' : 'bg-accent group-hover:bg-primary-container' }}"
                            style="height: {{ max($height, $point['value'] > 0 ? 4 : 2) }}%;">
                        </div>
                        {{-- Label --}}
                        <span class="text-[8px] text-neutral leading-none rotate-0 truncate w-full text-center">
                            {{ $point['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Legend --}}
            <div class="flex items-center gap-4 mt-3 text-xs text-on-surface-variant">
                <span class="flex items-center gap-1">
                    <span class="w-2 h-2 rounded-sm bg-accent inline-block"></span>
                    Jumlah Pinjaman
                </span>
                <span class="ml-auto font-semibold text-on-surface">
                    Total: {{ array_sum(array_column($trend, 'value')) }}
                </span>
            </div>
        </div>

        {{-- Top 5 Active Members --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
            <h2 class="font-heading text-sm font-semibold text-on-surface mb-4">Anggota Teraktif</h2>
            <div class="space-y-3">
                @forelse ($this->topMembers as $i => $member)
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold w-5 text-center
                            {{ $i === 0 ? 'text-warning' : ($i === 1 ? 'text-neutral' : ($i === 2 ? 'text-warning/60' : 'text-neutral')) }}">
                            #{{ $i + 1 }}
                        </span>
                        <div class="w-7 h-7 rounded-full bg-primary-fixed/20 text-primary-container flex items-center justify-center text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-on-surface truncate">{{ $member->name }}</p>
                        </div>
                        <span class="text-xs font-bold text-accent flex-shrink-0">{{ $member->loans_count }}×</span>
                    </div>
                @empty
                    <p class="text-xs text-on-surface-variant text-center py-4">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ───── ROW 3: Top Books + Loans by Category ───── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">

        {{-- Top 10 Books --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
            <h2 class="font-heading text-sm font-semibold text-on-surface mb-4">📚 Buku Terpopuler</h2>
            <div class="space-y-2">
                @php $maxLoans = $this->topBooks->first()?->loans_count ?: 1; @endphp
                @forelse ($this->topBooks as $i => $book)
                    <div class="flex items-center gap-3">
                        <span class="text-[10px] font-bold text-neutral w-4 text-right flex-shrink-0">#{{ $i + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-on-surface truncate">{{ $book->title }}</p>
                            <div class="mt-0.5 h-1.5 bg-surface-container rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500
                                    {{ $book->type === 'ebook' ? 'bg-info' : 'bg-accent' }}"
                                    style="width: {{ $maxLoans > 0 ? round($book->loans_count / $maxLoans * 100) : 0 }}%;">
                                </div>
                            </div>
                        </div>
                        <span class="text-xs font-bold {{ $book->type === 'ebook' ? 'text-info' : 'text-accent' }} flex-shrink-0">
                            {{ $book->loans_count }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-on-surface-variant text-center py-4">Belum ada peminjaman di periode ini.</p>
                @endforelse
            </div>
        </div>

        {{-- Loans by Category --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
            <h2 class="font-heading text-sm font-semibold text-on-surface mb-4">📂 Peminjaman per Kategori</h2>
            <div class="space-y-3">
                @php
                    $cats = $this->loansByCategory;
                    $maxCatLoans = $cats->max('loans_count') ?: 1;
                    $colors = ['bg-accent', 'bg-success', 'bg-info', 'bg-warning', 'bg-error/60', 'bg-primary-container', 'bg-neutral/50'];
                @endphp
                @forelse ($cats as $i => $cat)
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full flex-shrink-0 {{ $colors[$i % count($colors)] }}"></div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-center mb-0.5">
                                <p class="text-xs font-semibold text-on-surface truncate">{{ $cat->name }}</p>
                                <span class="text-[10px] text-on-surface-variant flex-shrink-0 ml-2">
                                    {{ $cat->books_count }} buku
                                </span>
                            </div>
                            <div class="h-1.5 bg-surface-container rounded-full overflow-hidden">
                                <div class="h-full rounded-full {{ $colors[$i % count($colors)] }} transition-all duration-500"
                                    style="width: {{ $maxCatLoans > 0 ? round($cat->loans_count / $maxCatLoans * 100) : 0 }}%;">
                                </div>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-on-surface flex-shrink-0 w-6 text-right">{{ $cat->loans_count }}</span>
                    </div>
                @empty
                    <p class="text-xs text-on-surface-variant text-center py-4">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ───── ROW 4: Recent Activity Tables ───── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Recent Loans --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant/30 flex items-center justify-between">
                <h2 class="font-heading text-sm font-semibold text-on-surface">Pinjaman Terbaru</h2>
                <a href="{{ route('admin.returns.index') }}" class="text-xs text-accent hover:underline">Lihat semua →</a>
            </div>
            <div class="divide-y divide-outline-variant/20">
                @forelse ($this->recentLoans as $loan)
                    <div class="px-5 py-3 flex items-center gap-3">
                        <div class="w-7 h-7 rounded-full bg-primary-fixed/15 text-primary-container flex items-center justify-center text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr($loan->user?->name ?? '?', 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-on-surface truncate">{{ $loan->book?->title ?? '—' }}</p>
                            <p class="text-[10px] text-on-surface-variant">{{ $loan->user?->name }} · {{ $loan->borrowed_at?->diffForHumans() }}</p>
                        </div>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full font-semibold flex-shrink-0
                            {{ $loan->status === 'returned' ? 'badge-success' : ($loan->is_overdue ? 'bg-error-container text-error' : 'badge-info') }}">
                            {{ $loan->status === 'returned' ? 'Kembali' : ($loan->is_overdue ? 'Terlambat' : 'Aktif') }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-6 text-xs text-center text-on-surface-variant">Belum ada peminjaman.</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Fines --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant/30 flex items-center justify-between">
                <h2 class="font-heading text-sm font-semibold text-on-surface">Denda Terbaru</h2>
                <a href="{{ route('admin.fines.index') }}" class="text-xs text-accent hover:underline">Lihat semua →</a>
            </div>
            <div class="divide-y divide-outline-variant/20">
                @forelse ($this->recentFines as $fine)
                    <div class="px-5 py-3 flex items-center gap-3">
                        <div class="w-7 h-7 rounded-full {{ $fine->status === 'paid' ? 'bg-success-light text-success' : 'bg-error-container text-error' }} flex items-center justify-center text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr($fine->user?->name ?? '?', 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-on-surface truncate">{{ $fine->user?->name ?? '—' }}</p>
                            <p class="text-[10px] text-on-surface-variant">{{ $fine->overdue_days }} hari terlambat · {{ $fine->created_at?->diffForHumans() }}</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-xs font-bold {{ $fine->status === 'paid' ? 'text-success' : 'text-error' }}">
                                Rp {{ number_format($fine->amount, 0, ',', '.') }}
                            </p>
                            <p class="text-[9px] text-on-surface-variant">{{ $fine->status === 'paid' ? '✅ Lunas' : '💳 Belum' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-6 text-xs text-center text-on-surface-variant">Belum ada denda.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
