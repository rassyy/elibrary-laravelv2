<div>
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="font-heading text-xl font-bold text-on-surface">Selamat Pagi, Admin!</h1>
        <p class="text-sm text-on-surface-variant mt-0.5">Berikut adalah ringkasan aktivitas perpustakaan hari ini.</p>
    </div>

    <div class="space-y-6">
        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $stats = [
                    ['label' => 'Total Buku', 'value' => $this->summaryStats['total_books'], 'color' => 'stat-card', 'icon' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25'],
                    ['label' => 'Total Anggota', 'value' => $this->summaryStats['total_members'], 'color' => 'stat-card-accent', 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
                    ['label' => 'Pinjaman Aktif', 'value' => $this->summaryStats['active_loans'], 'color' => 'stat-card-success', 'icon' => 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5'],
                    ['label' => 'Denda Belum Bayar', 'value' => 'Rp ' . number_format($this->summaryStats['unpaid_fines'], 0, ',', '.'), 'color' => 'stat-card-warning', 'icon' => 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z'],
                ];
            @endphp
            @foreach ($stats as $stat)
                <div class="bg-surface-container-lowest rounded-xl p-5 shadow-card {{ $stat['color'] }}">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm text-on-surface-variant font-medium">{{ $stat['label'] }}</p>
                            <p class="text-2xl font-heading font-bold text-on-surface mt-1">{{ $stat['value'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-surface-container rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Quick Actions --}}
        <div class="bg-surface-container-lowest rounded-xl p-6 shadow-card">
            <h2 class="font-heading text-lg font-semibold text-on-surface mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <a href="{{ route('admin.books.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors text-center">
                    <svg class="w-8 h-8 text-accent" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span class="text-sm font-medium text-on-surface">Tambah Buku</span>
                </a>
                <a href="{{ route('admin.loans.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors text-center">
                    <svg class="w-8 h-8 text-primary-container" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" /></svg>
                    <span class="text-sm font-medium text-on-surface">Peminjaman</span>
                </a>
                <a href="{{ route('admin.returns.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors text-center">
                    <svg class="w-8 h-8 text-success" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" /></svg>
                    <span class="text-sm font-medium text-on-surface">Pengembalian</span>
                </a>
                <a href="{{ route('admin.members.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors text-center">
                    <svg class="w-8 h-8 text-warning" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                    <span class="text-sm font-medium text-on-surface">Kelola Anggota</span>
                </a>
            </div>
        </div>

        {{-- ───── ROW 2: Tren Peminjaman & Buku Terpopuler ───── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Tren Peminjaman (2/3) --}}
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading text-lg font-bold text-on-surface">Tren Peminjaman</h2>
                    <div class="px-3 py-1.5 bg-surface-container-low rounded-lg text-xs font-semibold text-on-surface-variant border border-outline-variant/50">
                        7 Hari Terakhir
                    </div>
                </div>

                @php
                    $trend  = $this->loanTrend;
                    $trendVals = array_column($trend, 'value');
                    $maxVal = !empty($trendVals) ? max($trendVals) : 0;
                    $maxVal = max($maxVal, 1);
                @endphp

                {{-- Bar Chart Area --}}
                <div class="flex items-end gap-2 h-48 w-full border-b border-l border-outline-variant/30 pl-2 pb-2 relative">
                    {{-- Horizontal grid lines --}}
                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none pb-2">
                        <div class="w-full border-b border-outline-variant/20 border-dashed"></div>
                        <div class="w-full border-b border-outline-variant/20 border-dashed"></div>
                        <div class="w-full border-b border-outline-variant/20 border-dashed"></div>
                        <div class="w-full border-b border-outline-variant/20 border-dashed"></div>
                        <div class="w-full border-b border-outline-variant/20 border-dashed"></div>
                    </div>

                    @foreach ($trend as $point)
                        @php
                            $height = $maxVal > 0 ? round(($point['value'] / $maxVal) * 100) : 0;
                        @endphp
                        <div class="flex flex-col items-center gap-2 flex-1 min-w-[24px] relative z-10 group">
                            {{-- Tooltip --}}
                            <div class="absolute bottom-full mb-1 left-1/2 -translate-x-1/2 bg-on-surface text-surface-container-lowest text-[10px] font-bold px-2 py-1 rounded shadow-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap">
                                {{ $point['value'] }} pinjaman
                            </div>
                            {{-- Bar --}}
                            <div class="w-full max-w-[40px] rounded-t-sm transition-all duration-300
                                {{ $point['value'] === 0 ? 'bg-surface-container/50' : 'bg-primary-container border-t-[3px] border-primary group-hover:bg-primary-container/80' }}"
                                style="height: {{ max($height, $point['value'] > 0 ? 5 : 2) }}%;">
                            </div>
                        </div>
                    @endforeach
                </div>
                {{-- Labels --}}
                <div class="flex items-center gap-2 w-full pl-2 mt-2">
                    @foreach ($trend as $point)
                        <div class="flex-1 text-center text-xs font-semibold text-on-surface-variant">
                            {{ $point['label'] }}
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Buku Terpopuler (1/3) --}}
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading text-lg font-bold text-on-surface">Buku Terpopuler</h2>
                    <a href="{{ route('admin.books.index') }}" class="text-xs font-semibold text-accent hover:underline">Lihat Semua</a>
                </div>

                <div class="space-y-6">
                    @forelse ($this->topBooks as $book)
                        <div class="flex items-center gap-4">
                            {{-- Cover Image --}}
                            <div class="w-12 h-16 flex-shrink-0 bg-surface-container-high rounded border border-outline-variant/20 overflow-hidden shadow-sm">
                                @if ($book->cover_url && filter_var($book->cover_url, FILTER_VALIDATE_URL))
                                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-primary-fixed/30 text-primary-container/50">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-on-surface leading-tight truncate">{{ $book->title }}</h3>
                                <p class="text-xs text-on-surface-variant truncate mt-0.5">{{ $book->author }}</p>
                            </div>
                            {{-- Count --}}
                            <div class="text-right">
                                <span class="text-sm font-bold text-accent">{{ $book->loans_count }}</span>
                                <p class="text-[10px] text-on-surface-variant font-medium">kali</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-center text-on-surface-variant py-6">Belum ada data</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ───── ROW 3: Aktivitas Terbaru ───── --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-6 mb-8">
            <h2 class="font-heading text-lg font-bold text-on-surface mb-6">Aktivitas Terbaru</h2>

            <div class="relative">
                {{-- Vertical Line --}}
                <div class="absolute left-[7px] top-2 bottom-2 w-0.5 bg-outline-variant/30"></div>

                <div class="space-y-6">
                    @forelse ($this->recentActivities as $activity)
                        @php
                            $colorClass = match($activity['type']) {
                                'borrow' => 'bg-accent',
                                'return' => 'bg-on-surface',
                                'fine'   => 'bg-error',
                                default  => 'bg-neutral'
                            };
                        @endphp
                        <div class="relative pl-8 flex items-start sm:items-center flex-col sm:flex-row gap-1 sm:gap-6">
                            {{-- Dot --}}
                            <div class="absolute left-0 top-1.5 sm:top-1 w-4 h-4 rounded-full border-[3px] border-surface-container-lowest shadow-sm {{ $colorClass }}"></div>
                            
                            {{-- Time --}}
                            <div class="text-xs font-semibold text-on-surface-variant w-20 flex-shrink-0">
                                {{ \Carbon\Carbon::parse($activity['time'])->format('h:i A') }}
                            </div>
                            
                            {{-- Message --}}
                            <div class="text-sm text-on-surface flex-1">
                                {!! $activity['message'] !!}
                            </div>
                        </div>
                    @empty
                        <div class="pl-8 text-sm text-on-surface-variant">Belum ada aktivitas.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
