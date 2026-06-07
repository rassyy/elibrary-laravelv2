<div>
    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-on-surface">Katalog Buku</h1>
        <p class="text-sm text-on-surface-variant mt-1">Temukan buku favorit Anda dari koleksi perpustakaan digital.</p>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/40 shadow-card p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-3">
            {{-- Search --}}
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-neutral" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                <input wire:model.live.debounce.300ms="search" type="search"
                    placeholder="Cari judul, penulis, atau ISBN..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-full border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
            </div>

            {{-- Category --}}
            <select wire:model.live="filterCategory"
                class="px-3 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent outline-none min-w-[150px]">
                <option value="">Semua Kategori</option>
                @foreach ($this->categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            {{-- Type Chips --}}
            <div class="flex gap-2">
                @foreach ([''=>'Semua', 'available'=>'Tersedia', 'physical'=>'Fisik', 'ebook'=>'E-Book'] as $val => $lbl)
                    <button wire:click="$set('filterType', '{{ $val }}')"
                        class="px-3 py-2 rounded-full text-xs font-semibold transition-colors
                            {{ $filterType === $val
                                ? 'bg-accent text-white shadow-sm'
                                : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
                        {{ $lbl }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Active filters clear --}}
        @if ($search !== '' || $filterCategory !== '' || $filterType !== '')
            <div class="mt-3 flex items-center gap-2">
                <span class="text-xs text-on-surface-variant">Filter aktif:</span>
                @if ($search !== '')
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-accent/10 text-accent text-xs font-medium">
                        "{{ \Illuminate\Support\Str::limit($search, 20) }}"
                    </span>
                @endif
                <button wire:click="clearFilters" class="text-xs text-error hover:underline ml-auto">× Reset filter</button>
            </div>
        @endif
    </div>

    {{-- Book Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4 mb-6">
        @forelse ($this->books as $book)
            <button
                wire:key="book-{{ $book->id }}"
                wire:click="openDetail({{ $book->id }})"
                class="group text-left bg-surface-container-lowest rounded-2xl border border-outline-variant/40 shadow-card overflow-hidden hover:shadow-dropdown hover:border-accent/30 transition-all hover:-translate-y-0.5"
            >
                {{-- Cover Image or Placeholder --}}
                <div class="aspect-[3/4] w-full flex flex-col items-center justify-center relative overflow-hidden
                    {{ $book->cover_url && filter_var($book->cover_url, FILTER_VALIDATE_URL) ? 'bg-surface-container' : ($book->type === 'ebook'
                        ? 'bg-gradient-to-br from-info-light to-surface-container-high'
                        : ($book->stock === 0 ? 'bg-surface-container-high' : 'bg-gradient-to-br from-primary-fixed/30 to-surface-container-high')) }}">
                    @if ($book->cover_url && filter_var($book->cover_url, FILTER_VALIDATE_URL))
                        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    @else
                        @if ($book->type === 'ebook')
                            <svg class="w-8 h-8 text-info/50 mb-1" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>
                            </svg>
                        @else
                            <svg class="w-8 h-8 {{ $book->stock === 0 ? 'text-neutral/30' : 'text-primary-container/40' }} mb-1" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                            </svg>
                        @endif
                    @endif

                    {{-- Type Badge --}}
                    <div class="absolute top-2 left-2">
                        @if ($book->type === 'ebook')
                            <span class="badge-info px-1.5 py-0.5 rounded-md text-[9px] font-bold">E-Book</span>
                        @elseif ($book->stock === 0)
                            <span class="bg-surface-container border border-outline-variant text-neutral px-1.5 py-0.5 rounded-md text-[9px] font-bold">Habis</span>
                        @else
                            <span class="badge-success px-1.5 py-0.5 rounded-md text-[9px] font-bold">Fisik</span>
                        @endif
                    </div>
                </div>

                {{-- Info --}}
                <div class="p-2.5">
                    <p class="font-semibold text-xs text-on-surface leading-tight line-clamp-2 mb-1 group-hover:text-accent transition-colors">
                        {{ $book->title }}
                    </p>
                    <p class="text-[10px] text-on-surface-variant truncate">{{ $book->author }}</p>
                    <div class="flex items-center justify-between mt-1.5">
                        <span class="text-[9px] text-neutral bg-surface-container px-1.5 py-0.5 rounded-full">
                            {{ $book->category?->name ?? '—' }}
                        </span>
                        <span class="text-[10px] font-semibold {{ $book->type === 'ebook' ? 'text-info' : ($book->stock > 0 ? 'text-success' : 'text-neutral') }}">
                            {{ $book->stock_display }}
                        </span>
                    </div>
                </div>
            </button>
        @empty
            <div class="col-span-full py-16 text-center text-sm text-on-surface-variant">
                <svg class="w-10 h-10 text-neutral mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                </svg>
                Tidak ada buku yang cocok dengan filter Anda.
                <br>
                <button wire:click="clearFilters" class="mt-2 text-accent hover:underline text-sm">Reset filter</button>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($this->books->total() > 0)
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <p class="text-xs text-on-surface-variant">
                Menampilkan <span class="font-semibold text-on-surface">{{ $this->books->firstItem() }}–{{ $this->books->lastItem() }}</span>
                dari <span class="font-semibold text-on-surface">{{ $this->books->total() }}</span> buku
            </p>
            <div class="text-sm">{{ $this->books->links() }}</div>
        </div>
    @endif

    {{-- Book Detail Modal --}}
    @if ($detailBook)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            @keydown.escape.window="$wire.closeDetail()">
            <div class="bg-surface-container-lowest rounded-2xl shadow-dropdown w-full max-w-lg overflow-hidden"
                x-data x-transition>
                {{-- Cover + header --}}
                <div class="h-48 sm:h-64 flex items-center justify-center relative w-full overflow-hidden
                    {{ $detailBook->cover_url && filter_var($detailBook->cover_url, FILTER_VALIDATE_URL) ? 'bg-surface-container' : ($detailBook->type === 'ebook'
                        ? 'bg-gradient-to-br from-info-light to-surface-container-high'
                        : 'bg-gradient-to-br from-primary-fixed/30 to-surface-container-high') }}">
                    
                    @if ($detailBook->cover_url && filter_var($detailBook->cover_url, FILTER_VALIDATE_URL))
                        <img src="{{ $detailBook->cover_url }}" alt="{{ $detailBook->title }}" class="w-full h-full object-cover">
                        {{-- Overlay gradient for back button --}}
                        <div class="absolute inset-0 bg-gradient-to-b from-black/40 to-transparent h-1/2"></div>
                    @else
                        @if ($detailBook->type === 'ebook')
                            <svg class="w-14 h-14 text-info/40" fill="none" viewBox="0 0 24 24" stroke-width="0.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>
                            </svg>
                        @else
                            <svg class="w-14 h-14 text-primary-container/30" fill="none" viewBox="0 0 24 24" stroke-width="0.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                            </svg>
                        @endif
                    @endif
                    <button wire:click="closeDetail"
                        class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/20 flex items-center justify-center text-white hover:bg-black/30 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Content --}}
                <div class="p-6">
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <h2 class="font-heading text-lg font-bold text-on-surface leading-tight">{{ $detailBook->title }}</h2>
                            <p class="text-sm text-on-surface-variant mt-0.5">{{ $detailBook->author }}</p>
                        </div>
                        @if ($detailBook->type === 'ebook')
                            <span class="badge-info px-2.5 py-1 rounded-full text-xs font-semibold flex-shrink-0">📱 E-Book</span>
                        @else
                            <span class="{{ $detailBook->stock > 0 ? 'badge-success' : 'bg-surface-container text-neutral' }} px-2.5 py-1 rounded-full text-xs font-semibold flex-shrink-0">
                                📖 Fisik
                            </span>
                        @endif
                    </div>

                    {{-- Meta --}}
                    <div class="grid grid-cols-2 gap-2 text-sm mb-4">
                        <div class="bg-surface-container-low rounded-lg p-2.5">
                            <p class="text-xs text-on-surface-variant mb-0.5">Kategori</p>
                            <p class="font-semibold text-on-surface text-xs">{{ $detailBook->category?->name ?? '—' }}</p>
                        </div>
                        <div class="bg-surface-container-low rounded-lg p-2.5">
                            <p class="text-xs text-on-surface-variant mb-0.5">
                                {{ $detailBook->type === 'ebook' ? 'Akses' : 'Stok' }}
                            </p>
                            <p class="font-semibold {{ $detailBook->type === 'ebook' ? 'text-info' : ($detailBook->stock > 0 ? 'text-success' : 'text-error') }} text-xs">
                                {{ $detailBook->stock_display }} {{ $detailBook->type === 'physical' ? 'eksemplar' : '' }}
                            </p>
                        </div>
                        @if ($detailBook->isbn)
                            <div class="bg-surface-container-low rounded-lg p-2.5 col-span-2">
                                <p class="text-xs text-on-surface-variant mb-0.5">ISBN</p>
                                <p class="font-mono font-medium text-on-surface text-xs">{{ $detailBook->isbn }}</p>
                            </div>
                        @endif
                        @if ($detailBook->shelf_location)
                            <div class="bg-surface-container-low rounded-lg p-2.5">
                                <p class="text-xs text-on-surface-variant mb-0.5">Lokasi Rak</p>
                                <p class="font-mono font-semibold text-on-surface text-xs">{{ $detailBook->shelf_location }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Description --}}
                    @if ($detailBook->description)
                        <div class="mb-5">
                            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide mb-1.5">Deskripsi</p>
                            <p class="text-sm text-on-surface leading-relaxed">{{ $detailBook->description }}</p>
                        </div>
                    @endif

                    {{-- Action --}}
                    @if ($detailBook->type === 'ebook' && $detailBook->file_url)
                        <a href="{{ $detailBook->file_url }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-info text-white text-sm font-semibold rounded-xl hover:bg-info/90 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                            Buka E-Book
                        </a>
                    @elseif ($detailBook->type === 'physical')
                        <div class="p-3 rounded-xl bg-surface-container-low text-xs text-on-surface-variant text-center">
                            💡 Untuk meminjam buku fisik, silakan hubungi petugas perpustakaan.
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-error-container/30 text-xs text-on-surface-variant text-center">
                            Tautan e-book belum tersedia.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
