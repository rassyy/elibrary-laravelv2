<div>
    {{-- Flash --}}
    @if ($flashMessage)
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show" x-transition
            class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl border text-sm font-medium
                {{ $flashType === 'success' ? 'bg-success-light border-success/20 text-success' : 'bg-error-container border-error/20 text-on-error-container' }}">
            <span>{{ $flashMessage }}</span>
            <button wire:click="$set('flashMessage', null)" class="ml-auto opacity-60 hover:opacity-100">✕</button>
        </div>
    @endif

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="font-heading text-xl font-bold text-on-surface">Pengembalian Buku</h1>
        <p class="text-sm text-on-surface-variant mt-0.5">Proses pengembalian buku dan perhitungan denda otomatis.</p>
    </div>

    {{-- Filters --}}
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 mb-5 shadow-card">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-neutral" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                <input wire:model.live.debounce.300ms="search" type="search"
                    placeholder="Cari kode transaksi, nama anggota, atau judul buku..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-full border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
            </div>
            <select wire:model.live="filterStatus"
                class="px-3 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none min-w-[160px]">
                <option value="active">📖 Sedang Dipinjam</option>
                <option value="overdue">⚠️ Terlambat</option>
                <option value="returned">✅ Sudah Kembali</option>
                <option value="">🔍 Semua</option>
            </select>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-outline-variant/40 bg-surface-container-low">
                        <th class="px-4 py-3 text-left font-semibold text-on-surface-variant">Kode / Anggota</th>
                        <th class="px-4 py-3 text-left font-semibold text-on-surface-variant hidden md:table-cell">Buku</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Jatuh Tempo</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Status</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant hidden lg:table-cell">Denda Est.</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($this->loans as $loan)
                        @php
                            $isOverdue  = $loan->is_overdue;
                            $isReturned = $loan->status === 'returned';
                            $overdueDays = $loan->overdue_days;
                            $estFine    = $isOverdue ? $overdueDays * config('library.fine_per_day') : 0;
                        @endphp
                        <tr wire:key="loan-{{ $loan->id }}"
                            class="hover:bg-surface-container-low/50 transition-colors group
                                {{ $isOverdue ? 'bg-warning-light/30' : '' }}">
                            {{-- Code + Member --}}
                            <td class="px-4 py-3.5">
                                <p class="font-mono text-xs font-semibold text-primary-container">{{ $loan->transaction_code }}</p>
                                <p class="font-medium text-on-surface text-sm mt-0.5">{{ $loan->user?->name }}</p>
                            </td>
                            {{-- Book --}}
                            <td class="px-4 py-3.5 hidden md:table-cell">
                                <p class="font-medium text-on-surface truncate max-w-[200px]">{{ $loan->book?->title }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $loan->book?->author }}</p>
                            </td>
                            {{-- Due Date --}}
                            <td class="px-4 py-3.5 text-center">
                                <p class="text-sm font-semibold {{ $isOverdue ? 'text-error' : ($isReturned ? 'text-success' : 'text-on-surface') }}">
                                    {{ $loan->due_at?->format('d M Y') }}
                                </p>
                                @if ($isOverdue)
                                    <p class="text-xs text-error font-medium">+{{ $overdueDays }} hari</p>
                                @elseif (!$isReturned)
                                    <p class="text-xs text-on-surface-variant">
                                        {{ $loan->days_remaining }}h lagi
                                    </p>
                                @endif
                            </td>
                            {{-- Status --}}
                            <td class="px-4 py-3.5 text-center">
                                @if ($isReturned)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold badge-success">
                                        ✅ Kembali
                                    </span>
                                    @if ($loan->fine?->status === 'unpaid')
                                        <p class="text-xs text-error mt-0.5">Denda belum bayar</p>
                                    @endif
                                @elseif ($isOverdue)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-error-container text-error">
                                        ⚠️ Terlambat
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold badge-info">
                                        📖 Dipinjam
                                    </span>
                                @endif
                            </td>
                            {{-- Est. Fine --}}
                            <td class="px-4 py-3.5 text-center hidden lg:table-cell">
                                @if ($isReturned && $loan->fine)
                                    <span class="{{ $loan->fine->status === 'paid' ? 'text-success' : 'text-error' }} text-xs font-semibold">
                                        Rp {{ number_format($loan->fine->amount, 0, ',', '.') }}
                                        <span class="text-neutral font-normal">({{ $loan->fine->status === 'paid' ? 'lunas' : 'belum' }})</span>
                                    </span>
                                @elseif ($estFine > 0)
                                    <span class="text-warning text-xs font-semibold">
                                        ~Rp {{ number_format($estFine, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-neutral text-xs">—</span>
                                @endif
                            </td>
                            {{-- Action --}}
                            <td class="px-4 py-3.5 text-center">
                                @if (!$isReturned)
                                    <button
                                        wire:click="openReturn({{ $loan->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors
                                            {{ $isOverdue
                                                ? 'bg-error-container text-error hover:bg-error hover:text-white'
                                                : 'bg-accent/10 text-accent hover:bg-accent hover:text-white' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3"/>
                                        </svg>
                                        Kembalikan
                                    </button>
                                @else
                                    <span class="text-xs text-neutral">{{ $loan->returned_at?->format('d M Y') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-on-surface-variant">
                                Tidak ada data peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->loans->total() > 0)
            <div class="px-4 py-3 border-t border-outline-variant/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-surface-container-low/30">
                <p class="text-xs text-on-surface-variant">
                    Menampilkan <span class="font-semibold text-on-surface">{{ $this->loans->firstItem() }}–{{ $this->loans->lastItem() }}</span>
                    dari <span class="font-semibold text-on-surface">{{ $this->loans->total() }}</span> transaksi
                </p>
                <div class="text-sm">{{ $this->loans->links() }}</div>
            </div>
        @endif
    </div>

    {{-- Return Confirm Modal --}}
    @if ($confirmReturnLoan)
        @php
            $ld = $confirmReturnLoan;
            $od = $ld->is_overdue ? $ld->overdue_days : 0;
            $fine = $od * config('library.fine_per_day');
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            @keydown.escape.window="$wire.cancelReturn()">
            <div class="bg-surface-container-lowest rounded-2xl shadow-dropdown w-full max-w-md p-6"
                x-data x-transition>

                {{-- Title --}}
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-full {{ $od > 0 ? 'bg-error-container' : 'bg-success-light' }} flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 {{ $od > 0 ? 'text-error' : 'text-success' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-bold text-on-surface">Konfirmasi Pengembalian</h3>
                        <p class="text-xs text-on-surface-variant font-mono">{{ $ld->transaction_code }}</p>
                    </div>
                </div>

                {{-- Details --}}
                <div class="space-y-2 text-sm mb-5">
                    <div class="flex justify-between py-2 border-b border-outline-variant/20">
                        <span class="text-on-surface-variant">Anggota</span>
                        <span class="font-semibold text-on-surface">{{ $ld->user?->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-outline-variant/20">
                        <span class="text-on-surface-variant">Buku</span>
                        <span class="font-semibold text-on-surface text-right max-w-[60%]">{{ $ld->book?->title }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-outline-variant/20">
                        <span class="text-on-surface-variant">Jatuh Tempo</span>
                        <span class="font-semibold {{ $ld->is_overdue ? 'text-error' : 'text-on-surface' }}">{{ $ld->due_at?->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-outline-variant/20">
                        <span class="text-on-surface-variant">Tanggal Kembali</span>
                        <span class="font-semibold text-on-surface">{{ now()->format('d M Y') }}</span>
                    </div>

                    @if ($od > 0)
                        <div class="mt-3 p-3 rounded-lg bg-error-container/40 border border-error/20">
                            <div class="flex justify-between mb-1">
                                <span class="text-sm text-error font-medium">Keterlambatan</span>
                                <span class="font-bold text-error">{{ $od }} hari</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-error font-medium">Denda yang akan dibuat</span>
                                <span class="font-bold text-error text-base">Rp {{ number_format($fine, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-xs text-error/80 mt-1">Denda perlu dibayar oleh anggota melalui menu Denda.</p>
                        </div>
                    @else
                        <div class="mt-3 p-3 rounded-lg bg-success-light border border-success/20">
                            <p class="text-sm text-success font-medium">✅ Dikembalikan tepat waktu — tidak ada denda.</p>
                        </div>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="flex gap-3">
                    <button wire:click="cancelReturn"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-on-surface border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">
                        Batal
                    </button>
                    <button wire:click="processReturn"
                        wire:loading.attr="disabled" wire:loading.class="opacity-70"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-white rounded-lg transition-colors
                            {{ $od > 0 ? 'bg-error hover:bg-on-error-container' : 'bg-success hover:bg-success/90' }}">
                        <span wire:loading.remove wire:target="processReturn">Konfirmasi Kembali</span>
                        <span wire:loading wire:target="processReturn">Memproses...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
