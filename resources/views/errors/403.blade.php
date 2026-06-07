<x-layouts.error title="Akses Ditolak">
    <div class="mb-6 flex justify-center">
        <div class="w-24 h-24 bg-error-container rounded-full flex items-center justify-center text-on-error-container relative">
            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
            <span class="absolute -bottom-2 right-0 bg-error text-white text-xs font-bold px-2 py-0.5 rounded-md transform rotate-12">403</span>
        </div>
    </div>
    <h1 class="font-heading text-2xl lg:text-3xl font-bold text-on-surface mb-2">Akses Ditolak</h1>
    <p class="text-on-surface-variant mb-8">{{ $exception->getMessage() ?: 'Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.' }}</p>
    
    <div class="flex justify-center">
        <a href="{{ url('/') }}" class="px-6 py-3 bg-accent text-white text-sm font-semibold rounded-xl hover:bg-secondary-container transition-colors shadow-sm">
            Kembali ke Beranda
        </a>
    </div>
</x-layouts.error>
