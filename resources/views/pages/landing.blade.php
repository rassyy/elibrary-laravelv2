<x-app-layout title="Beranda">
    {{-- Navbar --}}
    <nav class="sticky top-0 z-30 bg-surface-container-lowest/80 backdrop-blur-lg border-b border-border">
        <div class="max-w-7xl mx-auto px-4 lg:px-6 h-16 flex items-center">
            <a href="/" class="flex items-center gap-2">
                <div class="w-9 h-9 bg-primary-container rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-on-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <span class="font-heading font-bold text-lg text-primary">Pustanova</span>
            </a>
            <div class="flex-1"></div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('member.dashboard') }}" class="text-sm font-medium text-on-surface-variant hover:text-on-surface transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-on-surface-variant hover:text-on-surface transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-accent text-white text-sm font-semibold rounded-lg hover:bg-secondary-container transition-colors shadow-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-primary via-primary-container to-primary">
        {{-- Decorative elements --}}
        <div class="absolute inset-0">
            <div class="absolute top-10 right-10 w-72 h-72 bg-accent/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 left-10 w-96 h-96 bg-inverse-primary/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-white/5 rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 lg:px-6 py-20 lg:py-28">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    <span class="text-sm font-medium text-white/80">Perpustakaan Hybrid — Fisik & Digital</span>
                </div>

                <h1 class="font-heading text-4xl lg:text-5xl font-bold text-white leading-tight mb-6">
                    Jelajahi Ribuan Buku<br>
                    <span class="text-inverse-primary">Dalam Satu Platform</span>
                </h1>

                <p class="text-lg text-white/70 leading-relaxed mb-8 max-w-lg">
                    Pinjam buku fisik dari rak perpustakaan atau akses e-book kapan saja, di mana saja. Sistem modern untuk pembaca modern.
                </p>

                <div class="flex flex-wrap gap-4">
                    @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-accent hover:bg-secondary-container text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all text-sm">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            Daftar Gratis
                        </a>
                    @endguest
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white font-semibold rounded-xl border border-white/20 transition-all text-sm">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                        Jelajahi Katalog
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Section --}}
    <section class="py-12 bg-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-4 lg:px-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                @php
                    $stats = [
                        ['value' => \App\Models\Book::count(), 'label' => 'Total Koleksi', 'icon' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25', 'color' => 'accent'],
                        ['value' => \App\Models\Book::physical()->count(), 'label' => 'Buku Fisik', 'icon' => 'M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z', 'color' => 'primary-container'],
                        ['value' => \App\Models\Book::ebook()->count(), 'label' => 'E-Book', 'icon' => 'M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3', 'color' => 'success'],
                        ['value' => \App\Models\User::members()->count(), 'label' => 'Anggota', 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z', 'color' => 'warning'],
                    ];
                @endphp
                @foreach ($stats as $stat)
                    <div class="bg-surface-container-lowest border border-outline-variant/50 rounded-2xl p-5 text-center hover:shadow-card transition-shadow">
                        <div class="inline-flex w-12 h-12 items-center justify-center bg-{{ $stat['color'] }}/10 rounded-xl mb-3">
                            <svg class="w-6 h-6 text-{{ $stat['color'] }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                            </svg>
                        </div>
                        <div class="font-heading text-2xl font-bold text-on-surface">{{ $stat['value'] }}</div>
                        <div class="text-sm text-on-surface-variant mt-1">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Popular Books Section --}}
    <section class="py-16 bg-background">
        <div class="max-w-7xl mx-auto px-4 lg:px-6">
            <div class="text-center mb-10">
                <h2 class="font-heading text-3xl font-bold text-on-surface mb-3">Buku Populer</h2>
                <p class="text-on-surface-variant max-w-xl mx-auto">Koleksi buku yang paling banyak dipinjam oleh anggota perpustakaan.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 lg:gap-6">
                @foreach (\App\Models\Book::orderBy('total_borrowed', 'desc')->take(5)->get() as $book)
                    <div class="group bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden hover:shadow-card-hover transition-all hover:-translate-y-1">
                        {{-- Cover Image or Placeholder --}}
                        <div class="aspect-[3/4] flex items-center justify-center p-4
                            {{ $book->cover_url && filter_var($book->cover_url, FILTER_VALIDATE_URL) ? 'p-0' : 'bg-gradient-to-br from-primary-fixed to-surface-container' }}">
                            @if ($book->cover_url && filter_var($book->cover_url, FILTER_VALIDATE_URL))
                                <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center">
                                    <svg class="w-10 h-10 text-primary-container/50 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                    <p class="font-heading text-xs font-medium text-primary-container/70 line-clamp-2">{{ $book->title }}</p>
                                </div>
                            @endif
                        </div>
                        <div class="p-3">
                            <h3 class="font-heading text-sm font-semibold text-on-surface line-clamp-1 mb-0.5">{{ $book->title }}</h3>
                            <p class="text-xs text-on-surface-variant line-clamp-1">{{ $book->author }}</p>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $book->is_ebook ? 'badge-info' : 'badge-success' }}">
                                    {{ $book->is_ebook ? '📱 E-Book' : '📖 Fisik' }}
                                </span>
                                @if ($book->is_physical)
                                    <span class="text-[10px] text-on-surface-variant">Stok: {{ $book->stock }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-16 bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-4 lg:px-6">
            <div class="text-center mb-10">
                <h2 class="font-heading text-3xl font-bold text-on-surface mb-3">Fitur Unggulan</h2>
                <p class="text-on-surface-variant max-w-xl mx-auto">Dirancang untuk memudahkan akses buku fisik dan digital.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                    $features = [
                        ['title' => 'Katalog Hybrid', 'desc' => 'Jelajahi koleksi buku fisik dan e-book dalam satu katalog terintegrasi dengan filter pintar.', 'icon' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z'],
                        ['title' => 'Peminjaman Mudah', 'desc' => 'Proses peminjaman cepat dengan kode transaksi otomatis. Pantau status pinjaman secara real-time.', 'icon' => 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5'],
                        ['title' => 'Akses E-Book', 'desc' => 'Baca e-book kapan saja lewat link langsung ke sumber digital tanpa batas waktu.', 'icon' => 'M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3'],
                    ];
                @endphp
                @foreach ($features as $feature)
                    <div class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 hover:shadow-card transition-shadow">
                        <div class="w-12 h-12 bg-primary-fixed rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}" />
                            </svg>
                        </div>
                        <h3 class="font-heading text-lg font-semibold text-on-surface mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-primary py-8">
        <div class="max-w-7xl mx-auto px-4 lg:px-6 text-center">
            <p class="text-sm text-white/60">© {{ date('Y') }} Pustanova e-Library. Sistem Informasi Perpustakaan Hybrid.</p>
        </div>
    </footer>
</x-app-layout>
