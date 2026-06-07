<x-layouts.member :title="'Beranda'">
    <div class="space-y-6">
        {{-- Welcome --}}
        <div class="bg-gradient-to-r from-primary-container to-primary rounded-2xl p-6 lg:p-8 text-white">
            <h1 class="font-heading text-2xl lg:text-3xl font-bold mb-2">Selamat datang, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-white/70 text-sm lg:text-base">Jelajahi katalog atau pantau status pinjaman Anda.</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $user = auth()->user();
                $memberStats = [
                    ['label' => 'Buku Dipinjam', 'value' => $user->activeLoans()->count(), 'max' => config('library.max_loans_per_member'), 'color' => 'accent'],
                    ['label' => 'Total Pinjaman', 'value' => $user->loans()->count(), 'color' => 'primary-container'],
                    ['label' => 'Denda Belum Bayar', 'value' => 'Rp ' . number_format($user->total_unpaid_fines, 0, ',', '.'), 'color' => $user->total_unpaid_fines > 0 ? 'error' : 'success'],
                    ['label' => 'Status', 'value' => $user->status === 'active' ? '✅ Aktif' : '🚫 Diblokir', 'color' => $user->status === 'active' ? 'success' : 'error'],
                ];
            @endphp
            @foreach ($memberStats as $stat)
                <div class="bg-surface-container-lowest rounded-xl p-4 border border-outline-variant/30 shadow-card">
                    <p class="text-xs text-on-surface-variant font-medium mb-1">{{ $stat['label'] }}</p>
                    <p class="text-lg font-heading font-bold text-on-surface">
                        {{ $stat['value'] }}
                        @if (isset($stat['max']))
                            <span class="text-sm font-normal text-on-surface-variant">/ {{ $stat['max'] }}</span>
                        @endif
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Quick Links --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="{{ route('member.catalog.index') }}" class="flex items-center gap-4 bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/30 hover:shadow-card-hover transition-all group">
                <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-accent" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                </div>
                <div>
                    <h3 class="font-heading font-semibold text-on-surface group-hover:text-accent transition-colors">Jelajahi Katalog</h3>
                    <p class="text-sm text-on-surface-variant">Cari dan temukan buku yang Anda butuhkan</p>
                </div>
            </a>
            <a href="{{ route('member.loans.index') }}" class="flex items-center gap-4 bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/30 hover:shadow-card-hover transition-all group">
                <div class="w-12 h-12 bg-primary-container/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-container" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>
                </div>
                <div>
                    <h3 class="font-heading font-semibold text-on-surface group-hover:text-primary-container transition-colors">Riwayat Pinjaman</h3>
                    <p class="text-sm text-on-surface-variant">Pantau status dan riwayat peminjaman Anda</p>
                </div>
            </a>
        </div>

        {{-- Active Loans & Recommendations --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left: Active Loans --}}
            <div class="lg:col-span-2 space-y-4">
                <h2 class="font-heading text-lg font-bold text-on-surface">Pinjaman Aktif Anda</h2>
                @if($activeLoans->isEmpty())
                    <div class="bg-surface-container-lowest rounded-xl p-8 border border-outline-variant/30 text-center">
                        <div class="w-12 h-12 bg-surface-container rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-on-surface">Belum ada buku yang dipinjam</p>
                        <p class="text-xs text-on-surface-variant mt-1">Cari buku menarik di katalog kami.</p>
                        <a href="{{ route('member.catalog.index') }}" class="inline-block mt-4 text-xs font-semibold text-accent hover:underline">Ke Katalog &rarr;</a>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($activeLoans as $loan)
                            <div class="bg-surface-container-lowest rounded-xl p-4 border border-outline-variant/30 flex items-start gap-4 hover:border-accent/30 hover:shadow-card transition-all">
                                <div class="w-10 h-14 bg-primary-container/20 rounded flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-primary-container" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-heading font-semibold text-sm text-on-surface truncate">{{ $loan->book->title }}</h3>
                                    <p class="text-xs text-on-surface-variant truncate">{{ $loan->book->author }}</p>
                                    <div class="mt-2 flex items-center gap-2">
                                        <span class="text-[10px] font-semibold {{ $loan->is_overdue ? 'text-error bg-error/10' : 'text-warning bg-warning/10' }} px-2 py-0.5 rounded-full">
                                            Jatuh Tempo: {{ $loan->due_at->format('d M Y') }}
                                        </span>
                                        @if($loan->is_overdue)
                                            <span class="text-[10px] font-semibold text-error">Terlambat {{ $loan->overdue_days }} hari</span>
                                        @else
                                            <span class="text-[10px] text-on-surface-variant">{{ $loan->days_remaining }} hari lagi</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <a href="{{ route('member.loans.index') }}" class="inline-block text-xs font-semibold text-accent hover:underline mt-2">Lihat Semua Riwayat &rarr;</a>
                    </div>
                @endif
            </div>

            {{-- Right: Recommendations --}}
            <div class="space-y-4">
                <h2 class="font-heading text-lg font-bold text-on-surface">Rekomendasi Populer</h2>
                <div class="grid grid-cols-2 gap-3">
                    @foreach($recommendedBooks as $book)
                        <a href="{{ route('member.catalog.index', ['search' => $book->title]) }}" class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 p-3 hover:border-accent/30 hover:shadow-card transition-all group block">
                            <div class="aspect-[3/4] w-full rounded-lg mb-2 flex items-center justify-center relative
                                {{ $book->type === 'ebook' ? 'bg-gradient-to-br from-info-light to-surface-container-high' : 'bg-gradient-to-br from-primary-fixed/30 to-surface-container-high' }}">
                                @if ($book->type === 'ebook')
                                    <span class="absolute top-1 left-1 badge-info px-1 py-0.5 rounded text-[8px] font-bold">E-Book</span>
                                @endif
                                <svg class="w-6 h-6 {{ $book->type === 'ebook' ? 'text-info/50' : 'text-primary-container/40' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                </svg>
                            </div>
                            <h3 class="font-heading font-semibold text-[11px] text-on-surface leading-tight line-clamp-2 group-hover:text-accent">{{ $book->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.member>
