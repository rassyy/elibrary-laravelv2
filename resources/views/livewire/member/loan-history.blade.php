<div>
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-on-surface">Riwayat Pinjaman</h1>
        <p class="text-sm text-on-surface-variant mt-1">Pantau semua aktivitas peminjaman buku Anda.</p>
    </div>

    {{-- Stats Row --}}
    @php $stats = $this->stats; @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card px-4 py-3 text-center cursor-pointer hover:border-accent/30 transition-colors
            {{ $filterStatus === '' ? 'border-accent/40 bg-accent/5' : '' }}"
            wire:click="$set('filterStatus', '')">
            <p class="text-2xl font-bold text-on-surface">{{ $stats['total'] }}</p>
            <p class="text-xs text-on-surface-variant mt-0.5">Total</p>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card px-4 py-3 text-center cursor-pointer hover:border-info/30 transition-colors
            {{ $filterStatus === 'active' ? 'border-info/40 bg-info-light' : '' }}"
            wire:click="$set('filterStatus', 'active')">
            <p class="text-2xl font-bold text-info">{{ $stats['active'] }}</p>
            <p class="text-xs text-on-surface-variant mt-0.5">Aktif</p>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card px-4 py-3 text-center cursor-pointer hover:border-error/30 transition-colors
            {{ $filterStatus === 'overdue' ? 'border-error/40 bg-error-container/30' : '' }}"
            wire:click="$set('filterStatus', 'overdue')">
            <p class="text-2xl font-bold text-error">{{ $stats['overdue'] }}</p>
            <p class="text-xs text-on-surface-variant mt-0.5">Terlambat</p>
        </div>
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card px-4 py-3 text-center cursor-pointer hover:border-success/30 transition-colors
            {{ $filterStatus === 'returned' ? 'border-success/40 bg-success-light' : '' }}"
            wire:click="$set('filterStatus', 'returned')">
            <p class="text-2xl font-bold text-success">{{ $stats['returned'] }}</p>
            <p class="text-xs text-on-surface-variant mt-0.5">Selesai</p>
        </div>
    </div>

    {{-- Loan Cards --}}
    <div class="space-y-3">
        @forelse ($this->loans as $loan)
            @php
                $isOverdue  = $loan->is_overdue;
                $isReturned = $loan->status === 'returned';
                $od = $loan->overdue_days;
            @endphp
            <div wire:key="loan-{{ $loan->id }}"
                class="bg-surface-container-lowest rounded-2xl border shadow-card p-4 transition-colors
                    {{ $isOverdue ? 'border-error/30 bg-error-container/10' : ($isReturned ? 'border-outline-variant/30' : 'border-info/20 bg-info-light/30') }}">
                <div class="flex items-start gap-3">
                    {{-- Book Icon --}}
                    <div class="w-10 h-12 rounded-lg flex items-center justify-center flex-shrink-0
                        {{ $isReturned ? 'bg-surface-container' : ($isOverdue ? 'bg-error-container' : 'bg-accent/10') }}">
                        <svg class="w-5 h-5 {{ $isReturned ? 'text-neutral' : ($isOverdue ? 'text-error' : 'text-accent') }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                        </svg>
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-on-surface truncate">{{ $loan->book?->title ?? '—' }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $loan->book?->author }}</p>
                            </div>
                            {{-- Status Badge --}}
                            @if ($isReturned)
                                <span class="badge-success px-2 py-0.5 rounded-full text-[11px] font-semibold flex-shrink-0">✅ Kembali</span>
                            @elseif ($isOverdue)
                                <span class="bg-error-container text-error px-2 py-0.5 rounded-full text-[11px] font-semibold flex-shrink-0">⚠️ Terlambat</span>
                            @else
                                <span class="badge-info px-2 py-0.5 rounded-full text-[11px] font-semibold flex-shrink-0">📖 Dipinjam</span>
                            @endif
                        </div>

                        {{-- Dates row --}}
                        <div class="flex flex-wrap gap-3 mt-2 text-xs text-on-surface-variant">
                            <span>
                                <span class="font-medium text-on-surface">Dipinjam:</span>
                                {{ $loan->borrowed_at?->format('d M Y') }}
                            </span>
                            <span>
                                <span class="font-medium {{ $isOverdue ? 'text-error' : 'text-on-surface' }}">Jatuh tempo:</span>
                                <span class="{{ $isOverdue ? 'text-error font-semibold' : '' }}">{{ $loan->due_at?->format('d M Y') }}</span>
                            </span>
                            @if ($isReturned && $loan->returned_at)
                                <span>
                                    <span class="font-medium text-success">Dikembalikan:</span>
                                    {{ $loan->returned_at->format('d M Y') }}
                                </span>
                            @endif
                        </div>

                        {{-- Overdue / Fine info --}}
                        @if ($isOverdue && !$isReturned)
                            <div class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-error-container text-error text-xs font-semibold">
                                ⚠️ Terlambat {{ $od }} hari — Estimasi denda: Rp {{ number_format($od * config('library.fine_per_day'), 0, ',', '.') }}
                            </div>
                        @endif

                        @if ($isReturned && $loan->fine)
                            <div class="mt-2 inline-flex items-center gap-2 text-xs">
                                <span class="font-medium text-on-surface-variant">Denda:</span>
                                <span class="font-bold {{ $loan->fine->status === 'paid' ? 'text-success' : 'text-error' }}">
                                    Rp {{ number_format($loan->fine->amount, 0, ',', '.') }}
                                    ({{ $loan->fine->status === 'paid' ? '✅ Lunas' : '💳 Belum Bayar' }})
                                </span>
                            </div>
                        @endif

                        {{-- Transaction Code --}}
                        <p class="font-mono text-[10px] text-neutral mt-1.5">{{ $loan->transaction_code }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-16 text-center text-sm text-on-surface-variant bg-surface-container-lowest rounded-2xl border border-outline-variant/40">
                <svg class="w-10 h-10 text-neutral mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                </svg>
                Belum ada riwayat pinjaman.
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($this->loans->total() > $this->perPage)
        <div class="mt-5 flex justify-center text-sm">{{ $this->loans->links() }}</div>
    @endif
</div>
