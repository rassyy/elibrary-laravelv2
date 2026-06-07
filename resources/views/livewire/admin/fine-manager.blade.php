<div>
    {{-- Flash --}}
    @if ($flashMessage)
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
            class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl border text-sm font-medium
                {{ $flashType === 'success' ? 'bg-success-light border-success/20 text-success' : 'bg-error-container border-error/20 text-on-error-container' }}">
            <span>{{ $flashMessage }}</span>
            <button wire:click="$set('flashMessage', null)" class="ml-auto opacity-60 hover:opacity-100">✕</button>
        </div>
    @endif

    {{-- Header + Summary Card --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-xl font-bold text-on-surface">Manajemen Denda</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Kelola pembayaran denda keterlambatan anggota.</p>
        </div>
        {{-- Total unpaid summary --}}
        <div class="bg-error-container/30 border border-error/20 rounded-xl px-5 py-3 text-right flex-shrink-0">
            <p class="text-xs text-on-surface-variant mb-1">Total Denda Belum Lunas</p>
            <p class="font-heading text-lg font-bold text-error">
                Rp {{ number_format($this->totalUnpaid, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 mb-5 shadow-card">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-neutral" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                <input wire:model.live.debounce.300ms="search" type="search"
                    placeholder="Cari nama anggota atau kode transaksi..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-full border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
            </div>
            <select wire:model.live="filterStatus"
                class="px-3 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none min-w-[150px]">
                <option value="unpaid">💳 Belum Lunas</option>
                <option value="paid">✅ Sudah Lunas</option>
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
                        <th class="px-4 py-3 text-left font-semibold text-on-surface-variant">Anggota</th>
                        <th class="px-4 py-3 text-left font-semibold text-on-surface-variant hidden md:table-cell">Buku / Kode</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Keterlambatan</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Jumlah Denda</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Status</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($this->fines as $fine)
                        <tr wire:key="fine-{{ $fine->id }}" class="hover:bg-surface-container-low/50 transition-colors group">
                            {{-- Member --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-error-container text-error flex items-center justify-center font-semibold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($fine->user?->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-on-surface">{{ $fine->user?->name ?? '—' }}</p>
                                        <p class="text-xs text-on-surface-variant">{{ $fine->user?->email }}</p>
                                    </div>
                                </div>
                            </td>
                            {{-- Book / Code --}}
                            <td class="px-4 py-3.5 hidden md:table-cell">
                                <p class="font-medium text-on-surface truncate max-w-[180px]">{{ $fine->loan?->book?->title ?? '—' }}</p>
                                <p class="font-mono text-xs text-on-surface-variant">{{ $fine->loan?->transaction_code }}</p>
                            </td>
                            {{-- Overdue Days --}}
                            <td class="px-4 py-3.5 text-center">
                                <span class="font-bold text-error">{{ $fine->overdue_days }}</span>
                                <span class="text-xs text-on-surface-variant"> hari</span>
                            </td>
                            {{-- Amount --}}
                            <td class="px-4 py-3.5 text-center">
                                <span class="font-bold text-sm {{ $fine->status === 'paid' ? 'text-success' : 'text-error' }}">
                                    Rp {{ number_format($fine->amount, 0, ',', '.') }}
                                </span>
                            </td>
                            {{-- Status --}}
                            <td class="px-4 py-3.5 text-center">
                                @if ($fine->status === 'paid')
                                    <div>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold badge-success">✅ Lunas</span>
                                        @if ($fine->paid_at)
                                            <p class="text-xs text-on-surface-variant mt-0.5">{{ $fine->paid_at->format('d M Y') }}</p>
                                        @endif
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-error-container text-error">💳 Belum</span>
                                @endif
                            </td>
                            {{-- Action --}}
                            <td class="px-4 py-3.5 text-center">
                                @if ($fine->status === 'unpaid')
                                    <button wire:click="openPay({{ $fine->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-success-light text-success border border-success/20 rounded-lg hover:bg-success hover:text-white hover:border-success transition-colors opacity-70 group-hover:opacity-100">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/>
                                        </svg>
                                        Tandai Lunas
                                    </button>
                                @else
                                    <span class="text-xs text-neutral">Oleh: {{ $fine->receiver?->name ?? '—' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-on-surface-variant">
                                Tidak ada data denda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->fines->total() > 0)
            <div class="px-4 py-3 border-t border-outline-variant/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-surface-container-low/30">
                <p class="text-xs text-on-surface-variant">
                    Menampilkan <span class="font-semibold text-on-surface">{{ $this->fines->firstItem() }}–{{ $this->fines->lastItem() }}</span>
                    dari <span class="font-semibold text-on-surface">{{ $this->fines->total() }}</span> denda
                </p>
                <div class="text-sm">{{ $this->fines->links() }}</div>
            </div>
        @endif
    </div>

    {{-- Pay Confirm Modal --}}
    @if ($payFineFine)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            @keydown.escape.window="$wire.cancelPay()">
            <div class="bg-surface-container-lowest rounded-2xl shadow-dropdown w-full max-w-sm p-6" x-data x-transition>
                <div class="w-12 h-12 rounded-full bg-success-light flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-success" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/>
                    </svg>
                </div>
                <h3 class="font-heading text-lg font-bold text-on-surface text-center mb-1">Konfirmasi Pelunasan</h3>
                <p class="text-sm text-on-surface-variant text-center mb-5">
                    Tandai denda berikut sebagai <strong class="text-success">sudah dibayar</strong>?
                </p>
                <div class="bg-surface-container rounded-xl p-4 mb-5 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Anggota</span>
                        <span class="font-semibold text-on-surface">{{ $payFineFine->user?->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Buku</span>
                        <span class="font-semibold text-on-surface text-right max-w-[55%]">{{ $payFineFine->loan?->book?->title }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Keterlambatan</span>
                        <span class="font-semibold text-error">{{ $payFineFine->overdue_days }} hari</span>
                    </div>
                    <div class="flex justify-between border-t border-outline-variant/30 pt-2 mt-1">
                        <span class="text-on-surface-variant font-semibold">Total Denda</span>
                        <span class="font-bold text-lg text-success">Rp {{ number_format($payFineFine->amount, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button wire:click="cancelPay"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-on-surface border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">
                        Batal
                    </button>
                    <button wire:click="markPaid"
                        wire:loading.attr="disabled" wire:loading.class="opacity-70"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-success hover:bg-success/90 rounded-lg transition-colors">
                        <span wire:loading.remove wire:target="markPaid">✓ Konfirmasi Lunas</span>
                        <span wire:loading wire:target="markPaid">Memproses...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
