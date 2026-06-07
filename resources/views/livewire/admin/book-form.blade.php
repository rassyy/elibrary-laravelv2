<div>
    {{-- ══════════════════════════════════════════════════
         BREADCRUMB
    ══════════════════════════════════════════════════ --}}
    <nav class="flex items-center gap-2 text-sm text-on-surface-variant mb-5">
        <a href="{{ route('admin.books.index') }}" class="hover:text-accent transition-colors font-medium">Kelola Buku</a>
        <svg class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
        </svg>
        <span class="text-on-surface font-semibold">{{ $isEdit ? 'Edit Buku' : 'Tambah Buku' }}</span>
    </nav>

    {{-- ══════════════════════════════════════════════════
         PAGE HEADER
    ══════════════════════════════════════════════════ --}}
    <div class="mb-6">
        <h1 class="font-heading text-xl font-bold text-on-surface">{{ $isEdit ? 'Edit Buku' : 'Tambah Buku Baru' }}</h1>
        <p class="text-sm text-on-surface-variant mt-0.5">
            {{ $isEdit ? 'Perbarui informasi buku yang sudah ada di koleksi.' : 'Tambahkan buku fisik atau e-book baru ke koleksi perpustakaan.' }}
        </p>
    </div>

    {{-- ══════════════════════════════════════════════════
         MAIN FORM LAYOUT: 2-col (form left, preview right)
    ══════════════════════════════════════════════════ --}}
    <form wire:submit.prevent="save" class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- ────────────────────────────────────────────
             LEFT COLUMN (spans 2/3): Form fields
        ──────────────────────────────────────────── --}}
        <div class="xl:col-span-2 space-y-5">

            {{-- ── SECTION: Tipe Buku (TYPE TOGGLE — paling atas karena mengontrol fields lain) ── --}}
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
                <h2 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide mb-4">Format Buku</h2>

                <div class="grid grid-cols-2 gap-3" role="radiogroup" aria-label="Pilih format buku">
                    {{-- Physical Book --}}
                    <label
                        for="type-physical"
                        class="relative flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer transition-all
                            {{ $type === 'physical'
                                ? 'border-accent bg-accent/5 shadow-sm'
                                : 'border-outline-variant hover:border-accent/40 hover:bg-surface-container-low' }}"
                    >
                        <input
                            wire:model.live="type"
                            id="type-physical"
                            type="radio"
                            value="physical"
                            class="sr-only"
                        >
                        {{-- Icon --}}
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center
                            {{ $type === 'physical' ? 'bg-accent/10' : 'bg-surface-container' }}">
                            <svg class="w-5 h-5 {{ $type === 'physical' ? 'text-accent' : 'text-neutral' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-sm {{ $type === 'physical' ? 'text-accent' : 'text-on-surface' }}">Buku Fisik</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Stok, rak, ISBN</p>
                        </div>
                        @if ($type === 'physical')
                            <div class="absolute top-2 right-2 w-4 h-4 rounded-full bg-accent flex items-center justify-center">
                                <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        @endif
                    </label>

                    {{-- E-Book --}}
                    <label
                        for="type-ebook"
                        class="relative flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer transition-all
                            {{ $type === 'ebook'
                                ? 'border-info bg-info-light shadow-sm'
                                : 'border-outline-variant hover:border-info/40 hover:bg-surface-container-low' }}"
                    >
                        <input
                            wire:model.live="type"
                            id="type-ebook"
                            type="radio"
                            value="ebook"
                            class="sr-only"
                        >
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center
                            {{ $type === 'ebook' ? 'bg-info/10' : 'bg-surface-container' }}">
                            <svg class="w-5 h-5 {{ $type === 'ebook' ? 'text-info' : 'text-neutral' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-sm {{ $type === 'ebook' ? 'text-info' : 'text-on-surface' }}">E-Book</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Link URL eksternal</p>
                        </div>
                        @if ($type === 'ebook')
                            <div class="absolute top-2 right-2 w-4 h-4 rounded-full bg-info flex items-center justify-center">
                                <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        @endif
                    </label>
                </div>
                @error('type')
                    <p class="mt-2 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- ── SECTION: Informasi Utama ── --}}
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
                <h2 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide mb-4">Informasi Utama</h2>

                <div class="space-y-4">
                    {{-- Judul --}}
                    <div>
                        <label for="title" class="block text-sm font-semibold text-on-surface mb-1.5">
                            Judul Buku <span class="text-error">*</span>
                        </label>
                        <input
                            wire:model="title"
                            id="title"
                            type="text"
                            placeholder="Masukkan judul buku"
                            class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-shadow"
                        >
                        @error('title')
                            <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Penulis --}}
                    <div>
                        <label for="author" class="block text-sm font-semibold text-on-surface mb-1.5">
                            Penulis <span class="text-error">*</span>
                        </label>
                        <input
                            wire:model="author"
                            id="author"
                            type="text"
                            placeholder="Nama penulis atau editor"
                            class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-shadow"
                        >
                        @error('author')
                            <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori + ISBN (2 col) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-on-surface mb-1.5">
                                Kategori <span class="text-error">*</span>
                            </label>
                            <select
                                wire:model="category_id"
                                id="category_id"
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-shadow"
                            >
                                <option value="">— Pilih Kategori —</option>
                                @foreach ($this->categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="isbn" class="block text-sm font-semibold text-on-surface mb-1.5">
                                ISBN <span class="text-neutral font-normal">(opsional)</span>
                            </label>
                            <input
                                wire:model="isbn"
                                id="isbn"
                                type="text"
                                placeholder="978-XXXXXXXXXX"
                                maxlength="20"
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral font-mono focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-shadow"
                            >
                            @error('isbn')
                                <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label for="description" class="block text-sm font-semibold text-on-surface mb-1.5">
                            Deskripsi <span class="text-neutral font-normal">(opsional)</span>
                        </label>
                        <textarea
                            wire:model="description"
                            id="description"
                            rows="4"
                            placeholder="Sinopsis atau ringkasan isi buku..."
                            class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none resize-y transition-shadow"
                        ></textarea>
                        @error('description')
                            <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Cover URL --}}
                    <div>
                        <label for="cover_url" class="block text-sm font-semibold text-on-surface mb-1.5">
                            URL Sampul Buku <span class="text-neutral font-normal">(opsional)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                            </div>
                            <input
                                wire:model.live="cover_url"
                                id="cover_url"
                                type="url"
                                placeholder="https://contoh.com/gambar-sampul.jpg"
                                class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-shadow"
                            >
                        </div>
                        @error('cover_url')
                            <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════════
                 CONDITIONAL SECTION — PHYSICAL
            ══════════════════════════════════════════════════ --}}
            @if ($type === 'physical')
                <div
                    class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5"
                    wire:key="section-physical"
                >
                    {{-- Section header with badge --}}
                    <div class="flex items-center gap-2 mb-4">
                        <h2 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide">Detail Buku Fisik</h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold badge-success">📖 Fisik</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Stok --}}
                        <div>
                            <label for="stock" class="block text-sm font-semibold text-on-surface mb-1.5">
                                Jumlah Stok <span class="text-error">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    wire:model="stock"
                                    id="stock"
                                    type="number"
                                    min="0"
                                    max="9999"
                                    placeholder="0"
                                    class="w-full px-4 py-2.5 pr-16 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-shadow"
                                >
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-neutral font-medium">eksemplar</span>
                            </div>
                            @error('stock')
                                <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Lokasi Rak --}}
                        <div>
                            <label for="shelf_location" class="block text-sm font-semibold text-on-surface mb-1.5">
                                Lokasi Rak <span class="text-neutral font-normal">(opsional)</span>
                            </label>
                            <input
                                wire:model="shelf_location"
                                id="shelf_location"
                                type="text"
                                placeholder="Contoh: A-03, Rak 2"
                                maxlength="50"
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral font-mono focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-shadow"
                            >
                            @error('shelf_location')
                                <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Stock info banner --}}
                    <div class="mt-3 p-3 rounded-lg bg-surface-container text-xs text-on-surface-variant">
                        💡 Stok akan berkurang otomatis saat peminjaman diproses dan bertambah saat buku dikembalikan.
                    </div>
                </div>
            @endif

            {{-- ══════════════════════════════════════════════════
                 CONDITIONAL SECTION — EBOOK
            ══════════════════════════════════════════════════ --}}
            @if ($type === 'ebook')
                <div
                    class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5"
                    wire:key="section-ebook"
                >
                    <div class="flex items-center gap-2 mb-4">
                        <h2 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide">Detail E-Book</h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold badge-info">📱 E-Book</span>
                    </div>

                    {{-- File URL --}}
                    <div>
                        <label for="file_url" class="block text-sm font-semibold text-on-surface mb-1.5">
                            Tautan E-Book <span class="text-error">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                                </svg>
                            </div>
                            <input
                                wire:model="file_url"
                                id="file_url"
                                type="url"
                                placeholder="https://drive.google.com/file/d/... atau tautan lainnya"
                                class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-shadow"
                            >
                        </div>
                        @error('file_url')
                            <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                        @enderror

                        {{-- Preview link if URL is filled --}}
                        @if ($file_url && filter_var($file_url, FILTER_VALIDATE_URL))
                            <div class="mt-2 flex items-center gap-2 text-xs text-success">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                URL valid —
                                <a href="{{ $file_url }}" target="_blank" rel="noopener noreferrer" class="font-medium hover:underline text-info">
                                    Buka tautan ↗
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- Ebook info banner --}}
                    <div class="mt-3 p-3 rounded-lg bg-info-light text-xs text-info">
                        💡 Tautan e-book (Google Drive, Dropbox, dll.) akan langsung dapat diakses oleh anggota tanpa perlu proses peminjaman fisik. Pastikan tautan bersifat publik atau dapat diakses.
                    </div>
                </div>
            @endif

        </div>

        {{-- ────────────────────────────────────────────
             RIGHT COLUMN (1/3): Preview Card + Actions
        ──────────────────────────────────────────── --}}
        <div class="space-y-5">

            {{-- ── Book Preview Card ── --}}
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5">
                <h3 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide mb-4">Pratinjau</h3>

                {{-- Cover Placeholder or Image --}}
                @if ($cover_url && filter_var($cover_url, FILTER_VALIDATE_URL))
                    <div class="aspect-[3/4] w-full max-w-[160px] mx-auto rounded-xl overflow-hidden mb-4 shadow-sm border border-outline-variant/30">
                        <img src="{{ $cover_url }}" alt="Cover Preview" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="aspect-[3/4] w-full max-w-[160px] mx-auto rounded-xl flex flex-col items-center justify-center mb-4
                        {{ $type === 'ebook'
                            ? 'bg-gradient-to-br from-info-light to-surface-container-high'
                            : 'bg-gradient-to-br from-primary-fixed to-surface-container-high' }}">
                        @if ($type === 'ebook')
                            <svg class="w-10 h-10 text-info/50 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                            </svg>
                        @else
                            <svg class="w-10 h-10 text-primary-container/40 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        @endif
                        <p class="text-xs text-center font-heading font-medium px-2 leading-tight
                            {{ $type === 'ebook' ? 'text-info/60' : 'text-primary-container/60' }}">
                            {{ $title !== '' ? Str::limit($title, 30) : 'Judul Buku' }}
                        </p>
                    </div>
                @endif

                {{-- Preview Info --}}
                <div class="space-y-2 text-sm">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-on-surface-variant text-xs">Judul</span>
                        <span class="font-medium text-on-surface text-right text-xs max-w-[60%] leading-tight">
                            {{ $title !== '' ? Str::limit($title, 40) : '—' }}
                        </span>
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-on-surface-variant text-xs">Penulis</span>
                        <span class="font-medium text-on-surface text-right text-xs max-w-[60%]">
                            {{ $author !== '' ? Str::limit($author, 30) : '—' }}
                        </span>
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-on-surface-variant text-xs">Format</span>
                        <span class="{{ $type === 'ebook' ? 'badge-info' : 'badge-success' }} inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold">
                            {{ $type === 'ebook' ? '📱 E-Book' : '📖 Fisik' }}
                        </span>
                    </div>
                    @if ($type === 'physical' && $stock !== '')
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-on-surface-variant text-xs">Stok</span>
                            <span class="font-semibold text-xs {{ (int)$stock === 0 ? 'text-error' : 'text-success' }}">
                                {{ $stock }} eksemplar
                            </span>
                        </div>
                    @endif
                    @if ($type === 'physical' && $shelf_location !== '')
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-on-surface-variant text-xs">Rak</span>
                            <span class="font-mono font-medium text-on-surface text-xs">{{ $shelf_location }}</span>
                        </div>
                    @endif
                    @if ($isbn !== '')
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-on-surface-variant text-xs">ISBN</span>
                            <span class="font-mono text-on-surface text-xs">{{ $isbn }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ── Action Buttons ── --}}
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card p-5 space-y-3">
                <h3 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide">Simpan</h3>

                {{-- Primary Submit --}}
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:loading.class="opacity-70 cursor-wait"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-accent hover:bg-secondary-container text-white text-sm font-semibold rounded-lg shadow-sm hover:shadow transition-all"
                >
                    <span wire:loading.remove>
                        <svg class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Buku' }}
                    </span>
                    <span wire:loading class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        Menyimpan...
                    </span>
                </button>

                {{-- Cancel --}}
                <button
                    type="button"
                    wire:click="cancel"
                    class="w-full px-4 py-2.5 text-sm font-semibold text-on-surface-variant border border-outline-variant rounded-lg hover:bg-surface-container transition-colors"
                >
                    Batal
                </button>
            </div>

            {{-- ── Edit mode: Danger Zone ── --}}
            @if ($isEdit)
                <div class="bg-error-container/30 rounded-xl border border-error/20 p-4">
                    <p class="text-xs font-semibold text-error uppercase tracking-wide mb-2">Zona Berbahaya</p>
                    <p class="text-xs text-on-error-container mb-3 leading-relaxed">
                        Menghapus buku akan memindahkannya ke tempat sampah. Buku yang masih dipinjam tidak dapat dihapus.
                    </p>
                    <a
                        href="{{ route('admin.books.index') }}"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-error hover:underline"
                    >
                        ← Kembali ke daftar buku
                    </a>
                </div>
            @endif
        </div>

    </form>
</div>
