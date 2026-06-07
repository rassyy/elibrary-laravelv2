<div>
    <h2 class="font-heading text-2xl font-bold text-on-surface mb-2">Masuk ke Akun</h2>
    <p class="text-on-surface-variant text-sm mb-8">Masukkan email dan password untuk mengakses perpustakaan.</p>

    {{-- Session Error --}}
    @if (session('error'))
        <div class="mb-6 p-4 bg-error-container rounded-lg border border-error/20">
            <p class="text-sm font-medium text-on-error-container">{{ session('error') }}</p>
        </div>
    @endif

    <form wire:submit.prevent="authenticate" class="space-y-5">
        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-on-surface mb-1.5">Email</label>
            <input
                wire:model="email"
                id="email"
                type="email"
                placeholder="nama@email.com"
                class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-neutral-light focus:border-accent focus:ring-2 focus:ring-accent/20 text-sm"
                autofocus
            >
            @error('email')
                <p class="mt-1.5 text-sm text-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-semibold text-on-surface mb-1.5">Password</label>
            <div class="relative" x-data="{ show: false }">
                <input
                    wire:model="password"
                    id="password"
                    :type="show ? 'text' : 'password'"
                    placeholder="Masukkan password"
                    class="w-full px-4 py-3 pr-12 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-neutral-light focus:border-accent focus:ring-2 focus:ring-accent/20 text-sm"
                >
                <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral hover:text-on-surface transition-colors">
                    <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg x-show="show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-sm text-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center gap-2">
            <input wire:model="remember" id="remember" type="checkbox" class="w-4 h-4 rounded border-outline-variant text-accent focus:ring-accent/20">
            <label for="remember" class="text-sm text-on-surface-variant">Ingat saya</label>
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="w-full py-3 px-4 bg-accent hover:bg-secondary-container text-white font-semibold rounded-lg shadow-sm hover:shadow-md transition-all text-sm"
            wire:loading.attr="disabled"
            wire:loading.class="opacity-70 cursor-wait"
        >
            <span wire:loading.remove>Masuk</span>
            <span wire:loading class="flex items-center justify-center gap-2">
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                Memproses...
            </span>
        </button>
    </form>

    {{-- Register Link --}}
    <p class="mt-6 text-center text-sm text-on-surface-variant">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-accent hover:text-secondary transition-colors">Daftar sekarang</a>
    </p>
</div>
