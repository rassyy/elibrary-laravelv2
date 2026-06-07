<x-app-layout :title="$title ?? 'Masuk'">
    <div class="min-h-screen flex">
        {{-- Left: Branding Panel --}}
        <div class="hidden lg:flex lg:w-1/2 bg-primary-container relative overflow-hidden items-center justify-center">
            {{-- Decorative gradient overlay --}}
            <div class="absolute inset-0 bg-gradient-to-br from-primary/90 to-primary-container/80"></div>
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-20 left-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 right-20 w-96 h-96 bg-accent/10 rounded-full blur-3xl"></div>
            </div>

            <div class="relative z-10 text-center px-12 max-w-lg">
                {{-- Logo --}}
                <div class="mb-8 inline-flex items-center justify-center w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl">
                    <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>

                <h1 class="font-heading text-4xl font-bold text-white mb-4">Pustanova</h1>
                <p class="text-on-primary-container text-lg leading-relaxed">
                    Sistem Perpustakaan Hybrid — Kelola buku fisik dan e-book dalam satu platform yang modern.
                </p>

                {{-- Stats decorative --}}
                <div class="mt-12 grid grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white font-heading">500+</div>
                        <div class="text-sm text-on-primary-container/70">Koleksi Buku</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white font-heading">200+</div>
                        <div class="text-sm text-on-primary-container/70">Anggota Aktif</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white font-heading">24/7</div>
                        <div class="text-sm text-on-primary-container/70">Akses E-Book</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Auth Form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">
                {{-- Mobile logo --}}
                <div class="lg:hidden text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-container rounded-2xl mb-4">
                        <svg class="w-8 h-8 text-on-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h1 class="font-heading text-2xl font-bold text-primary">Pustanova</h1>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</x-app-layout>
