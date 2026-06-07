<div>
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-on-surface">Profil Saya</h1>
        <p class="text-sm text-on-surface-variant mt-1">Kelola informasi akun dan kata sandi Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Avatar Card --}}
        <div class="lg:col-span-1">
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/40 shadow-card p-6 text-center">
                {{-- Avatar --}}
                <div class="w-20 h-20 rounded-full bg-primary-container flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-on-primary">{{ strtoupper(substr($name, 0, 1)) }}</span>
                </div>
                <p class="font-heading font-bold text-on-surface text-lg">{{ $name }}</p>
                <p class="text-sm text-on-surface-variant mt-0.5">{{ $email }}</p>

                <div class="mt-4 pt-4 border-t border-outline-variant/30 space-y-2 text-left">
                    <div class="flex justify-between text-sm">
                        <span class="text-on-surface-variant">Total Pinjaman</span>
                        <span class="font-semibold text-on-surface">{{ auth()->user()->loans()->count() }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-on-surface-variant">Aktif</span>
                        <span class="font-semibold {{ auth()->user()->activeLoans()->count() > 0 ? 'text-info' : 'text-on-surface' }}">
                            {{ auth()->user()->activeLoans()->count() }}
                        </span>
                    </div>
                    @php $unpaid = auth()->user()->unpaidFines()->sum('amount'); @endphp
                    <div class="flex justify-between text-sm">
                        <span class="text-on-surface-variant">Denda Belum Bayar</span>
                        <span class="font-semibold {{ $unpaid > 0 ? 'text-error' : 'text-success' }}">
                            {{ $unpaid > 0 ? 'Rp '.number_format($unpaid, 0, ',', '.') : 'Bersih' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Forms --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Profile Form --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/40 shadow-card p-5">
                <h2 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide mb-4">Informasi Akun</h2>

                {{-- Flash --}}
                @if ($profileFlash)
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
                        class="mb-4 flex items-center gap-2 px-3 py-2.5 rounded-lg bg-success-light border border-success/20 text-success text-sm font-medium">
                        ✅ {{ $profileFlash }}
                        <button wire:click="$set('profileFlash', null)" class="ml-auto opacity-60 hover:opacity-100 text-xs">✕</button>
                    </div>
                @endif

                <form wire:submit.prevent="saveProfile" class="space-y-4">
                    {{-- Name --}}
                    <div>
                        <label for="profile-name" class="block text-sm font-semibold text-on-surface mb-1.5">
                            Nama Lengkap <span class="text-error">*</span>
                        </label>
                        <input wire:model="name" id="profile-name" type="text"
                            class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
                        @error('name') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="profile-email" class="block text-sm font-semibold text-on-surface mb-1.5">
                            Alamat Email <span class="text-error">*</span>
                        </label>
                        <input wire:model="email" id="profile-email" type="email"
                            class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
                        @error('email') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Phone + Address --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="profile-phone" class="block text-sm font-semibold text-on-surface mb-1.5">
                                Nomor HP <span class="text-neutral font-normal">(opsional)</span>
                            </label>
                            <input wire:model="phone" id="profile-phone" type="tel"
                                placeholder="0812xxxxxxxx"
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
                            @error('phone') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="profile-address" class="block text-sm font-semibold text-on-surface mb-1.5">
                                Alamat <span class="text-neutral font-normal">(opsional)</span>
                            </label>
                            <input wire:model="address" id="profile-address" type="text"
                                placeholder="Jl. ..."
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            wire:loading.attr="disabled" wire:loading.class="opacity-70"
                            class="px-5 py-2.5 bg-accent text-white text-sm font-semibold rounded-lg hover:bg-secondary-container transition-colors">
                            <span wire:loading.remove wire:target="saveProfile">Simpan Perubahan</span>
                            <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Password Form --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/40 shadow-card p-5">
                <h2 class="font-heading text-sm font-semibold text-on-surface-variant uppercase tracking-wide mb-4">Ubah Kata Sandi</h2>

                {{-- Flash --}}
                @if ($passwordFlash)
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
                        class="mb-4 flex items-center gap-2 px-3 py-2.5 rounded-lg bg-success-light border border-success/20 text-success text-sm font-medium">
                        ✅ {{ $passwordFlash }}
                        <button wire:click="$set('passwordFlash', null)" class="ml-auto opacity-60 hover:opacity-100 text-xs">✕</button>
                    </div>
                @endif

                @if ($passwordError)
                    <div class="mb-4 px-3 py-2.5 rounded-lg bg-error-container border border-error/20 text-on-error-container text-sm font-medium">
                        ❌ {{ $passwordError }}
                    </div>
                @endif

                <form wire:submit.prevent="changePassword" class="space-y-4">
                    <div>
                        <label for="current-password" class="block text-sm font-semibold text-on-surface mb-1.5">
                            Kata Sandi Saat Ini <span class="text-error">*</span>
                        </label>
                        <input wire:model="currentPassword" id="current-password" type="password"
                            placeholder="••••••••"
                            class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="new-password" class="block text-sm font-semibold text-on-surface mb-1.5">
                                Kata Sandi Baru <span class="text-error">*</span>
                            </label>
                            <input wire:model="newPassword" id="new-password" type="password"
                                placeholder="Min. 8 karakter"
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
                            @error('newPassword') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password-confirm" class="block text-sm font-semibold text-on-surface mb-1.5">
                                Konfirmasi Kata Sandi <span class="text-error">*</span>
                            </label>
                            <input wire:model="passwordConfirmation" id="password-confirm" type="password"
                                placeholder="Ulangi kata sandi baru"
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            wire:loading.attr="disabled" wire:loading.class="opacity-70"
                            class="px-5 py-2.5 bg-surface-container text-on-surface border border-outline-variant text-sm font-semibold rounded-lg hover:bg-error-container hover:text-error hover:border-error/30 transition-colors">
                            <span wire:loading.remove wire:target="changePassword">Ubah Kata Sandi</span>
                            <span wire:loading wire:target="changePassword">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
