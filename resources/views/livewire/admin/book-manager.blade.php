<div>
    {{-- ══════════════════════════════════════════════════
         FLASH MESSAGE
    ══════════════════════════════════════════════════ --}}
    @if ($flashMessage)
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 4000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl border text-sm font-medium
                {{ $flashType === 'success'
                    ? 'bg-success-light border-success/20 text-success'
                    : 'bg-error-container border-error/20 text-on-error-container' }}"
        >
            @if ($flashType === 'success')
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            @else
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            @endif
            <span>{{ $flashMessage }}</span>
            <button wire:click="$set('flashMessage', null)" class="ml-auto opacity-60 hover:opacity-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    {{-- Session flash (from redirect after save) --}}
    @if (session('success'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 4000)"
            x-show="show"
            x-transition
            class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl border border-success/20 bg-success-light text-success text-sm font-medium"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════
         PAGE HEADER
    ══════════════════════════════════════════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="font-heading text-xl font-bold text-on-surface">Kelola Buku</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">
                Kelola seluruh koleksi buku fisik dan e-book perpustakaan.
            </p>
        </div>
        <a
            href="{{ route('admin.books.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-accent hover:bg-secondary-container text-white text-sm font-semibold rounded-lg shadow-sm hover:shadow transition-all"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Buku
        </a>
    </div>

    {{-- ══════════════════════════════════════════════════
         FILTER BAR
    ══════════════════════════════════════════════════ --}}
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 mb-5 shadow-card">
        <div class="flex flex-col lg:flex-row gap-3">
            {{-- Search (pill shape, per Stitch spec) --}}
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-neutral" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    wire:model.live.debounce.300ms="search"
                    id="book-search"
                    type="search"
                    placeholder="Cari judul, penulis, atau ISBN..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-full border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none"
                >
                @if ($search !== '')
                    <div wire:loading.delay wire:target="search" class="absolute right-4 top-1/2 -translate-y-1/2">
                        <svg class="w-4 h-4 animate-spin text-accent" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                    </div>
                @endif
            </div>

            {{-- Filter: Type --}}
            <select
                wire:model.live="filterType"
                id="filter-type"
                class="px-3 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none min-w-[140px]"
            >
                <option value="">Semua Format</option>
                <option value="physical">📖 Buku Fisik</option>
                <option value="ebook">📱 E-Book</option>
            </select>

            {{-- Filter: Category --}}
            <select
                wire:model.live="filterCategory"
                id="filter-category"
                class="px-3 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none min-w-[160px]"
            >
                <option value="">Semua Kategori</option>
                @foreach ($this->categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            {{-- Per page --}}
            <select
                wire:model.live="perPage"
                id="per-page"
                class="px-3 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none"
            >
                <option value="10">10 / hal</option>
                <option value="25">25 / hal</option>
                <option value="50">50 / hal</option>
            </select>

            {{-- Reset button (show only when filters active) --}}
            @if ($search !== '' || $filterType !== '' || $filterCategory !== '')
                <button
                    wire:click="resetFilters"
                    class="inline-flex items-center gap-1.5 px-3 py-2.5 text-sm font-medium text-on-surface-variant hover:text-error border border-outline-variant hover:border-error/40 rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                    Reset
                </button>
            @endif
        </div>

        {{-- Active filter chips --}}
        @if ($search !== '' || $filterType !== '' || $filterCategory !== '')
            <div class="flex flex-wrap gap-2 mt-3 pt-3 border-t border-outline-variant/30">
                @if ($search !== '')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-accent/10 text-accent text-xs font-medium rounded-full">
                        🔍 "{{ Str::limit($search, 20) }}"
                        <button wire:click="$set('search', '')" class="hover:opacity-70">×</button>
                    </span>
                @endif
                @if ($filterType !== '')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-primary-container/10 text-primary-container text-xs font-medium rounded-full">
                        {{ $filterType === 'physical' ? '📖 Fisik' : '📱 E-Book' }}
                        <button wire:click="$set('filterType', '')" class="hover:opacity-70">×</button>
                    </span>
                @endif
                @if ($filterCategory !== '')
                    @php $cat = $this->categories->firstWhere('id', (int)$filterCategory); @endphp
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-surface-container-highest text-on-surface text-xs font-medium rounded-full">
                        📂 {{ $cat?->name ?? 'Kategori' }}
                        <button wire:click="$set('filterCategory', '')" class="hover:opacity-70">×</button>
                    </span>
                @endif
            </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════
         TABLE CARD
    ══════════════════════════════════════════════════ --}}
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card overflow-hidden">
        {{-- Loading overlay --}}
        <div wire:loading.delay class="absolute inset-0 bg-white/50 z-10 rounded-xl flex items-center justify-center">
            <div class="flex items-center gap-2 px-4 py-2 bg-surface-container-lowest rounded-full shadow-card text-sm text-on-surface-variant">
                <svg class="w-4 h-4 animate-spin text-accent" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Memuat...
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-outline-variant/40 bg-surface-container-low">
                        {{-- Sortable: Judul --}}
                        <th class="px-4 py-3 text-left">
                            <button
                                wire:click="sortBy('title')"
                                class="inline-flex items-center gap-1 font-semibold text-on-surface-variant hover:text-on-surface transition-colors"
                            >
                                Judul / Penulis
                                <span class="text-[10px] {{ $sortField === 'title' ? 'text-accent' : 'opacity-30' }}">
                                    {{ $sortField === 'title' ? ($sortDirection === 'asc' ? '▲' : '▼') : '⇅' }}
                                </span>
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left font-semibold text-on-surface-variant">Kategori</th>
                        {{-- Sortable: Type --}}
                        <th class="px-4 py-3 text-left">
                            <button
                                wire:click="sortBy('type')"
                                class="inline-flex items-center gap-1 font-semibold text-on-surface-variant hover:text-on-surface transition-colors"
                            >
                                Format
                                <span class="text-[10px] {{ $sortField === 'type' ? 'text-accent' : 'opacity-30' }}">
                                    {{ $sortField === 'type' ? ($sortDirection === 'asc' ? '▲' : '▼') : '⇅' }}
                                </span>
                            </button>
                        </th>
                        {{-- Sortable: Stock --}}
                        <th class="px-4 py-3 text-center">
                            <button
                                wire:click="sortBy('stock')"
                                class="inline-flex items-center gap-1 font-semibold text-on-surface-variant hover:text-on-surface transition-colors"
                            >
                                Stok
                                <span class="text-[10px] {{ $sortField === 'stock' ? 'text-accent' : 'opacity-30' }}">
                                    {{ $sortField === 'stock' ? ($sortDirection === 'asc' ? '▲' : '▼') : '⇅' }}
                                </span>
                            </button>
                        </th>
                        {{-- Sortable: Borrowed --}}
                        <th class="px-4 py-3 text-center hidden lg:table-cell">
                            <button
                                wire:click="sortBy('total_borrowed')"
                                class="inline-flex items-center gap-1 font-semibold text-on-surface-variant hover:text-on-surface transition-colors"
                            >
                                Dipinjam
                                <span class="text-[10px] {{ $sortField === 'total_borrowed' ? 'text-accent' : 'opacity-30' }}">
                                    {{ $sortField === 'total_borrowed' ? ($sortDirection === 'asc' ? '▲' : '▼') : '⇅' }}
                                </span>
                            </button>
                        </th>
                        <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($this->books as $book)
                        <tr
                            wire:key="book-{{ $book->id }}"
                            class="hover:bg-surface-container-low/50 transition-colors group"
                        >
                            {{-- Judul + Penulis --}}
                            <td class="px-4 py-3.5 max-w-xs">
                                <div class="flex items-start gap-3">
                                    {{-- Book cover placeholder --}}
                                    <div class="flex-shrink-0 w-9 h-12 rounded-md flex items-center justify-center
                                        {{ $book->is_ebook ? 'bg-info-light' : 'bg-primary-fixed' }}">
                                        @if ($book->is_ebook)
                                            <svg class="w-5 h-5 text-info" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 text-primary-container" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-on-surface truncate leading-tight">{{ $book->title }}</p>
                                        <p class="text-xs text-on-surface-variant mt-0.5 truncate">{{ $book->author }}</p>
                                        @if ($book->isbn)
                                            <p class="text-[10px] text-neutral mt-0.5 font-mono">ISBN: {{ $book->isbn }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Kategori --}}
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container text-on-surface-variant">
                                    {{ $book->category?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- Format Badge --}}
                            <td class="px-4 py-3.5">
                                @if ($book->is_ebook)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold badge-info">
                                        <span>📱</span> E-Book
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold badge-success">
                                        <span>📖</span> Fisik
                                    </span>
                                @endif
                            </td>

                            {{-- Stok --}}
                            <td class="px-4 py-3.5 text-center">
                                @if ($book->is_ebook)
                                    <span class="text-xs font-semibold text-info">∞</span>
                                @else
                                    <span class="text-sm font-semibold
                                        {{ $book->stock === 0 ? 'text-error' : ($book->stock <= 2 ? 'text-warning' : 'text-success') }}">
                                        {{ $book->stock }}
                                    </span>
                                    @if ($book->shelf_location)
                                        <p class="text-[10px] text-neutral mt-0.5">{{ $book->shelf_location }}</p>
                                    @endif
                                @endif
                            </td>

                            {{-- Total Dipinjam --}}
                            <td class="px-4 py-3.5 text-center hidden lg:table-cell">
                                <span class="text-sm font-semibold text-on-surface">{{ $book->total_borrowed }}</span>
                                <span class="text-[10px] text-neutral">×</span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('admin.books.edit', $book->id) }}"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-accent/10 hover:text-accent transition-colors"
                                        title="Edit buku"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </a>

                                    {{-- E-Book: open link --}}
                                    @if ($book->is_ebook && $book->file_url)
                                        <a
                                            href="{{ $book->file_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-info-light hover:text-info transition-colors"
                                            title="Buka tautan e-book"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                            </svg>
                                        </a>
                                    @endif

                                    {{-- Delete --}}
                                    <button
                                        wire:click="confirmDelete({{ $book->id }}, '{{ addslashes($book->title) }}')"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-error-container hover:text-error transition-colors"
                                        title="Hapus buku"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center">
                                        <svg class="w-8 h-8 text-neutral-light" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                        </svg>
                                    </div>
                                    <p class="font-semibold text-on-surface">Tidak ada buku ditemukan</p>
                                    @if ($search !== '' || $filterType !== '' || $filterCategory !== '')
                                        <p class="text-sm text-on-surface-variant">Coba ubah filter atau kata kunci pencarian.</p>
                                        <button wire:click="resetFilters" class="text-sm text-accent hover:underline font-medium">Reset filter</button>
                                    @else
                                        <p class="text-sm text-on-surface-variant">Belum ada buku di perpustakaan ini.</p>
                                        <a href="{{ route('admin.books.create') }}" class="text-sm text-accent hover:underline font-medium">Tambah buku pertama</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ── Footer: Result Count + Pagination ── --}}
        @if ($this->books->total() > 0)
            <div class="px-4 py-3 border-t border-outline-variant/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-surface-container-low/30">
                <p class="text-xs text-on-surface-variant">
                    Menampilkan
                    <span class="font-semibold text-on-surface">{{ $this->books->firstItem() }}–{{ $this->books->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-on-surface">{{ $this->books->total() }}</span>
                    buku
                </p>
                <div class="text-sm">
                    {{ $this->books->links() }}
                </div>
            </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════
         DELETE CONFIRM MODAL
    ══════════════════════════════════════════════════ --}}
    @if ($confirmDeleteId)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            x-data
            x-init="$nextTick(() => $el.focus())"
            @keydown.escape.window="$wire.cancelDelete()"
        >
            <div
                class="bg-surface-container-lowest rounded-2xl shadow-dropdown w-full max-w-sm p-6"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
            >
                {{-- Icon --}}
                <div class="w-12 h-12 rounded-full bg-error-container flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-error" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                </div>
                <h3 class="font-heading text-lg font-bold text-on-surface text-center mb-2">Hapus Buku?</h3>
                <p class="text-sm text-on-surface-variant text-center mb-6 leading-relaxed">
                    Buku <strong class="text-on-surface">"{{ $confirmDeleteTitle }}"</strong> akan dipindahkan ke tempat sampah.
                    Data dapat dipulihkan oleh superadmin.
                </p>
                <div class="flex gap-3">
                    <button
                        wire:click="cancelDelete"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-on-surface border border-outline-variant rounded-lg hover:bg-surface-container transition-colors"
                    >
                        Batal
                    </button>
                    <button
                        wire:click="deleteBook"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-70 cursor-wait"
                        wire:target="deleteBook"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-error hover:bg-on-error-container rounded-lg transition-colors"
                    >
                        <span wire:loading.remove wire:target="deleteBook">Ya, Hapus</span>
                        <span wire:loading wire:target="deleteBook">Menghapus...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
