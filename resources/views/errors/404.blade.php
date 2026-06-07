<x-layouts.error title="Halaman Tidak Ditemukan">
    <div class="mb-6 flex justify-center">
        <div class="w-24 h-24 bg-surface-container rounded-full flex items-center justify-center text-primary-container relative">
            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span class="absolute -bottom-2 right-0 bg-error text-white text-xs font-bold px-2 py-0.5 rounded-md transform rotate-12">404</span>
        </div>
    </div>
    <h1 class="font-heading text-2xl lg:text-3xl font-bold text-on-surface mb-2">Halaman Tidak Ditemukan</h1>
    <p class="text-on-surface-variant mb-8">Maaf, halaman yang Anda tuju mungkin telah dipindahkan atau tidak pernah ada.</p>
    
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ url()->previous() }}" class="px-6 py-3 border border-outline-variant text-on-surface text-sm font-semibold rounded-xl hover:bg-surface-container transition-colors">
            Kembali ke Sebelumnya
        </a>
        <a href="{{ url('/') }}" class="px-6 py-3 bg-accent text-white text-sm font-semibold rounded-xl hover:bg-secondary-container transition-colors shadow-sm">
            Ke Beranda Utama
        </a>
    </div>
</x-layouts.error>
