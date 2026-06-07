<div>
    {{-- SUCCESS STATE --}}
    @if ($successCode)
        <div class="max-w-md mx-auto mt-10">
            <div class="bg-surface-container-lowest rounded-2xl border border-success/30 shadow-card p-8 text-center">
                <div class="w-16 h-16 rounded-full bg-success-light flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-success" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <h2 class="font-heading text-xl font-bold text-on-surface mb-2">Peminjaman Berhasil!</h2>
                <p class="text-sm text-on-surface-variant mb-4">Kode transaksi peminjaman:</p>
                <div class="bg-surface-container rounded-xl p-4 mb-6">
                    <p class="font-mono text-2xl font-bold text-primary-container tracking-widest">{{ $successCode }}</p>
                </div>
                <p class="text-xs text-on-surface-variant mb-6">
                    Buku dipinjam selama <strong>{{ config('library.loan_duration_days') }} hari</strong>.
                    Denda keterlambatan <strong>Rp {{ number_format(config('library.fine_per_day'), 0, ',', '.') }}/hari</strong>.
                </p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button wire:click="resetForm"
                        class="flex-1 px-4 py-2.5 bg-accent text-white text-sm font-semibold rounded-lg hover:bg-secondary-container transition-colors">
                        + Pinjam Buku Lain
                    </button>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex-1 px-4 py-2.5 border border-outline-variant text-on-surface text-sm font-semibold rounded-lg hover:bg-surface-container transition-colors text-center">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    @else

    {{-- MAIN FORM --}}
    <div>
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="font-heading text-xl font-bold text-on-surface">Peminjaman Buku</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Proses peminjaman buku fisik untuk anggota perpustakaan.</p>
        </div>

        {{-- Error Banner --}}
        @if ($errorMessage)
            <div class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl border border-error/20 bg-error-container text-on-error-container text-sm font-medium">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
                <span>{{ $errorMessage }}</span>
                <button wire:click="$set('errorMessage', null)" class="ml-auto opacity-60 hover:opacity-100">✕</button>
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            {{-- LEFT: Search forms --}}
            <div class="xl:col-span-2 space-y-5">

                {{-- STEP 1: Pilih Anggota --}}
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-6 h-6 rounded-full bg-accent flex items-center justify-center text-white text-xs font-bold flex-shrink-0">1</div>
                        <h2 class="font-heading text-sm font-semibold text-on-surface uppercase tracking-wide">Pilih Anggota</h2>
                    </div>

                    @if ($selectedMember)
                        {{-- Selected member card --}}
                        <div class="flex items-center justify-between p-3 rounded-xl bg-accent/5 border border-accent/20">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary-fixed/20 text-primary-container flex items-center justify-center font-bold">
                                    {{ strtoupper(substr($selectedMember->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-on-surface">{{ $selectedMember->name }}</p>
                                    <p class="text-xs text-on-surface-variant">{{ $selectedMember->email }}</p>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Pinjaman aktif: <strong class="{{ $selectedMember->active_loans_count >= config('library.max_loans_per_member') ? 'text-error' : 'text-success' }}">
                                            {{ $selectedMember->active_loans_count }} / {{ config('library.max_loans_per_member') }}
                                        </strong>
                                    </p>
                                </div>
                            </div>
                            <button wire:click="clearMember"
                                class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:text-error transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    @else
                        {{-- Search input --}}
                        <div class="relative" x-data="{ open: @entangle('memberSearch').live }">
                            <div class="relative">
                                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-neutral" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                </svg>
                                <input
                                    wire:model.live.debounce.300ms="memberSearch"
                                    id="member-search"
                                    type="text"
                                    placeholder="Ketik nama atau email anggota..."
                                    autocomplete="off"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none"
                                >
                            </div>

                            {{-- Dropdown results --}}
                            @if (strlen($memberSearch) >= 2)
                                <div class="absolute z-20 left-0 right-0 top-full mt-1 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-dropdown overflow-hidden">
                                    @forelse ($this->memberResults as $m)
                                        <button
                                            wire:click="selectMember({{ $m->id }})"
                                            type="button"
                                            class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-surface-container-low transition-colors border-b border-outline-variant/20 last:border-0"
                                        >
                                            <div class="w-8 h-8 rounded-full bg-primary-fixed/20 text-primary-container flex items-center justify-center font-semibold text-xs flex-shrink-0">
                                                {{ strtoupper(substr($m->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-sm text-on-surface truncate">{{ $m->name }}</p>
                                                <p class="text-xs text-on-surface-variant truncate">{{ $m->email }}</p>
                                            </div>
                                            <span class="ml-auto text-xs text-on-surface-variant flex-shrink-0">
                                                {{ $m->active_loans_count }}/{{ config('library.max_loans_per_member') }} pinjaman
                                            </span>
                                        </button>
                                    @empty
                                        <div class="px-4 py-3 text-sm text-on-surface-variant text-center">
                                            Tidak ada anggota aktif ditemukan.
                                        </div>
                                    @endforelse
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- STEP 2: Pilih Buku --}}
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-6 h-6 rounded-full {{ $selectedMember ? 'bg-accent' : 'bg-outline-variant' }} flex items-center justify-center text-white text-xs font-bold flex-shrink-0">2</div>
                        <h2 class="font-heading text-sm font-semibold {{ $selectedMember ? 'text-on-surface' : 'text-on-surface-variant' }} uppercase tracking-wide">Pilih Buku Fisik</h2>
                    </div>

                    @if (!$selectedMember)
                        <p class="text-sm text-on-surface-variant">Pilih anggota terlebih dahulu.</p>
                    @elseif ($selectedBook)
                        {{-- Selected book card --}}
                        <div class="flex items-center justify-between p-3 rounded-xl bg-success-light border border-success/20">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-12 rounded-lg bg-primary-fixed/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-primary-container" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-on-surface">{{ $selectedBook->title }}</p>
                                    <p class="text-xs text-on-surface-variant">{{ $selectedBook->author }}</p>
                                    <p class="text-xs text-success font-medium mt-0.5">Stok tersisa: {{ $selectedBook->stock }}</p>
                                </div>
                            </div>
                            <button wire:click="clearBook"
                                class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:text-error transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    @else
                        {{-- Book search --}}
                        <div class="relative">
                            <div class="relative">
                                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-neutral" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                </svg>
                                <input
                                    wire:model.live.debounce.300ms="bookSearch"
                                    id="book-search-loan"
                                    type="text"
                                    placeholder="Cari judul atau penulis buku..."
                                    autocomplete="off"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none"
                                >
                            </div>

                            @if (strlen($bookSearch) >= 2)
                                <div class="absolute z-20 left-0 right-0 top-full mt-1 bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-dropdown overflow-hidden">
                                    @forelse ($this->bookResults as $b)
                                        <button
                                            wire:click="selectBook({{ $b->id }})"
                                            type="button"
                                            class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-surface-container-low transition-colors border-b border-outline-variant/20 last:border-0"
                                        >
                                            <div class="min-w-0 flex-1">
                                                <p class="font-semibold text-sm text-on-surface truncate">{{ $b->title }}</p>
                                                <p class="text-xs text-on-surface-variant truncate">{{ $b->author }} · {{ $b->category?->name }}</p>
                                            </div>
                                            <span class="text-xs font-semibold text-success flex-shrink-0">Stok: {{ $b->stock }}</span>
                                        </button>
                                    @empty
                                        <div class="px-4 py-3 text-sm text-on-surface-variant text-center">
                                            Tidak ada buku fisik dengan stok tersedia.
                                        </div>
                                    @endforelse
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- STEP 3: Catatan --}}
                @if ($selectedMember && $selectedBook)
                    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-6 h-6 rounded-full bg-accent flex items-center justify-center text-white text-xs font-bold flex-shrink-0">3</div>
                            <h2 class="font-heading text-sm font-semibold text-on-surface uppercase tracking-wide">Catatan (Opsional)</h2>
                        </div>
                        <textarea
                            wire:model="notes"
                            rows="2"
                            placeholder="Catatan tambahan untuk peminjaman ini..."
                            class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none resize-none"
                        ></textarea>
                    </div>
                @endif

            </div>

            {{-- RIGHT: Summary + Process Button --}}
            <div class="space-y-5">
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5 sticky top-24">
                    <h3 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide mb-4">Ringkasan Peminjaman</h3>

                    <div class="space-y-3 text-sm mb-5">
                        <div class="flex justify-between items-start gap-2">
                            <span class="text-on-surface-variant text-xs">Anggota</span>
                            <span class="font-semibold text-on-surface text-right text-xs max-w-[60%]">
                                {{ $selectedMember?->name ?? '—' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-start gap-2">
                            <span class="text-on-surface-variant text-xs">Buku</span>
                            <span class="font-semibold text-on-surface text-right text-xs max-w-[60%] leading-tight">
                                {{ $selectedBook?->title ?? '—' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-start gap-2">
                            <span class="text-on-surface-variant text-xs">Tanggal Pinjam</span>
                            <span class="font-semibold text-on-surface text-xs">{{ now()->isoFormat('D MMM Y') }}</span>
                        </div>
                        <div class="flex justify-between items-start gap-2">
                            <span class="text-on-surface-variant text-xs">Jatuh Tempo</span>
                            <span class="font-semibold text-warning text-xs">{{ $this->dueDate }}</span>
                        </div>
                        <div class="flex justify-between items-start gap-2">
                            <span class="text-on-surface-variant text-xs">Durasi</span>
                            <span class="font-semibold text-on-surface text-xs">{{ config('library.loan_duration_days') }} hari</span>
                        </div>
                        <div class="flex justify-between items-start gap-2">
                            <span class="text-on-surface-variant text-xs">Denda/hari</span>
                            <span class="font-semibold text-error text-xs">Rp {{ number_format(config('library.fine_per_day'), 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button
                        wire:click="processLoan"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-70 cursor-wait"
                        wire:target="processLoan"
                        @disabled(!$selectedMemberId || !$selectedBookId)
                        class="w-full flex items-center justify-center gap-2 px-4 py-3 text-sm font-semibold rounded-lg transition-all
                            {{ $selectedMemberId && $selectedBookId
                                ? 'bg-accent text-white hover:bg-secondary-container shadow-sm hover:shadow'
                                : 'bg-surface-container text-neutral cursor-not-allowed' }}"
                    >
                        <span wire:loading.remove wire:target="processLoan">
                            <svg class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                            Proses Peminjaman
                        </span>
                        <span wire:loading wire:target="processLoan" class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
