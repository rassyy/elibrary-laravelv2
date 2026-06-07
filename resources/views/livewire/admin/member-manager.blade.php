<div>
    {{-- Flash --}}
    @if ($flashMessage)
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
            class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl border text-sm font-medium
                {{ $flashType === 'success' ? 'bg-success-light border-success/20 text-success' : 'bg-error-container border-error/20 text-on-error-container' }}">
            <span>{{ $flashMessage }}</span>
            <button wire:click="$set('flashMessage', null)" class="ml-auto opacity-60 hover:opacity-100">✕</button>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="font-heading text-xl font-bold text-on-surface">Kelola Anggota</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Pantau dan kelola status anggota perpustakaan.</p>
        </div>
    </div>

    {{-- Filter bar --}}
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 mb-5 shadow-card">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-neutral" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                <input wire:model.live.debounce.300ms="search" type="search"
                    placeholder="Cari nama, email, atau nomor HP..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-full border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
            </div>
            <select wire:model.live="filterStatus"
                class="px-3 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none min-w-[140px]">
                <option value="">Semua Status</option>
                <option value="active">✅ Aktif</option>
                <option value="blocked">🚫 Diblokir</option>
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
                        <th class="px-4 py-3 text-left font-semibold text-on-surface-variant hidden md:table-cell">Kontak</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Status</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Pinjaman Aktif</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant hidden lg:table-cell">Denda</th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($this->members as $member)
                        <tr wire:key="member-{{ $member->id }}" class="hover:bg-surface-container-low/50 transition-colors group">
                            {{-- Avatar + Name --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 font-semibold text-sm
                                        {{ $member->status === 'blocked' ? 'bg-error-container text-error' : 'bg-primary-fixed/20 text-primary-container' }}">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-on-surface">{{ $member->name }}</p>
                                        <p class="text-xs text-on-surface-variant">{{ $member->email }}</p>
                                    </div>
                                </div>
                            </td>
                            {{-- Contact --}}
                            <td class="px-4 py-3.5 hidden md:table-cell">
                                <p class="text-xs text-on-surface-variant">{{ $member->phone ?? '—' }}</p>
                            </td>
                            {{-- Status Badge --}}
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold
                                    {{ $member->status === 'active' ? 'badge-success' : 'bg-error-container text-error' }}">
                                    {{ $member->status === 'active' ? 'Aktif' : 'Diblokir' }}
                                </span>
                            </td>
                            {{-- Active Loans --}}
                            <td class="px-4 py-3.5 text-center">
                                <span class="font-semibold text-sm {{ $member->active_loans_count > 0 ? 'text-warning' : 'text-on-surface-variant' }}">
                                    {{ $member->active_loans_count }}
                                </span>
                                <span class="text-xs text-neutral"> / {{ config('library.max_loans_per_member') }}</span>
                            </td>
                            {{-- Unpaid Fines --}}
                            <td class="px-4 py-3.5 text-center hidden lg:table-cell">
                                @if ($member->unpaid_fines_count > 0)
                                    <span class="font-semibold text-xs text-error">
                                        Rp {{ number_format($member->total_unpaid_fines ?? 0, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-xs text-neutral">Bersih</span>
                                @endif
                            </td>
                            {{-- Actions --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
                                    {{-- View detail --}}
                                    <button wire:click="viewMember({{ $member->id }})"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-accent/10 hover:text-accent transition-colors"
                                        title="Lihat detail">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                        </svg>
                                    </button>
                                    {{-- Toggle status --}}
                                    <button
                                        wire:click="toggleStatus({{ $member->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="toggleStatus({{ $member->id }})"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg transition-colors
                                            {{ $member->status === 'active'
                                                ? 'text-on-surface-variant hover:bg-error-container hover:text-error'
                                                : 'text-on-surface-variant hover:bg-success-light hover:text-success' }}"
                                        title="{{ $member->status === 'active' ? 'Blokir anggota' : 'Aktifkan anggota' }}">
                                        @if ($member->status === 'active')
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636"/>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                            </svg>
                                        @endif
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-on-surface-variant">
                                Tidak ada anggota ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($this->members->total() > 0)
            <div class="px-4 py-3 border-t border-outline-variant/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-surface-container-low/30">
                <p class="text-xs text-on-surface-variant">
                    Menampilkan <span class="font-semibold text-on-surface">{{ $this->members->firstItem() }}–{{ $this->members->lastItem() }}</span>
                    dari <span class="font-semibold text-on-surface">{{ $this->members->total() }}</span> anggota
                </p>
                <div class="text-sm">{{ $this->members->links() }}</div>
            </div>
        @endif
    </div>

    {{-- Member Detail Modal --}}
    @if ($viewingMember)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            @keydown.escape.window="$wire.closeDetail()">
            <div class="bg-surface-container-lowest rounded-2xl shadow-dropdown w-full max-w-lg max-h-[90vh] overflow-y-auto"
                x-data x-transition>
                {{-- Modal Header --}}
                <div class="sticky top-0 bg-surface-container-lowest border-b border-outline-variant/30 px-6 py-4 flex items-center justify-between rounded-t-2xl">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary-fixed/20 text-primary-container flex items-center justify-center font-bold">
                            {{ strtoupper(substr($viewingMember->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-heading font-bold text-on-surface">{{ $viewingMember->name }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $viewingMember->email }}</p>
                        </div>
                    </div>
                    <button wire:click="closeDetail"
                        class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-5">
                    {{-- Info rows --}}
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="bg-surface-container-low rounded-lg p-3">
                            <p class="text-xs text-on-surface-variant mb-1">Status</p>
                            <span class="font-semibold {{ $viewingMember->status === 'active' ? 'text-success' : 'text-error' }}">
                                {{ $viewingMember->status === 'active' ? '✅ Aktif' : '🚫 Diblokir' }}
                            </span>
                        </div>
                        <div class="bg-surface-container-low rounded-lg p-3">
                            <p class="text-xs text-on-surface-variant mb-1">Bergabung</p>
                            <p class="font-semibold text-on-surface">{{ $viewingMember->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="bg-surface-container-low rounded-lg p-3">
                            <p class="text-xs text-on-surface-variant mb-1">No. HP</p>
                            <p class="font-semibold text-on-surface">{{ $viewingMember->phone ?? '—' }}</p>
                        </div>
                        <div class="bg-surface-container-low rounded-lg p-3">
                            <p class="text-xs text-on-surface-variant mb-1">Total Pinjaman</p>
                            <p class="font-semibold text-on-surface">{{ $viewingMember->loans_count ?? 0 }} kali</p>
                        </div>
                    </div>

                    {{-- Active Loans --}}
                    <div>
                        <p class="text-sm font-semibold text-on-surface mb-2">Pinjaman Aktif ({{ $viewingMember->activeLoans->count() }})</p>
                        @forelse ($viewingMember->activeLoans as $loan)
                            <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low mb-2">
                                <div>
                                    <p class="text-sm font-medium text-on-surface">{{ $loan->book?->title ?? '—' }}</p>
                                    <p class="text-xs text-on-surface-variant">Jatuh tempo: {{ $loan->due_at?->format('d M Y') }}</p>
                                </div>
                                @if ($loan->is_overdue)
                                    <span class="text-xs font-semibold text-error bg-error-container px-2 py-0.5 rounded-full">
                                        Terlambat {{ $loan->overdue_days }}h
                                    </span>
                                @else
                                    <span class="text-xs font-semibold text-success">Aktif</span>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-on-surface-variant">Tidak ada pinjaman aktif.</p>
                        @endforelse
                    </div>

                    {{-- Unpaid Fines --}}
                    @if ($viewingMember->unpaidFines->count() > 0)
                        <div>
                            <p class="text-sm font-semibold text-error mb-2">Denda Belum Bayar ({{ $viewingMember->unpaidFines->count() }})</p>
                            @foreach ($viewingMember->unpaidFines as $fine)
                                <div class="flex items-center justify-between p-3 rounded-lg bg-error-container/30 mb-2">
                                    <p class="text-xs text-on-surface-variant">{{ $fine->overdue_days }} hari keterlambatan</p>
                                    <p class="text-sm font-bold text-error">Rp {{ number_format($fine->amount, 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
