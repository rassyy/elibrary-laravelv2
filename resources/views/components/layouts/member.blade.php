<x-app-layout :title="$title ?? 'e-Library'">
    <div class="min-h-screen flex flex-col pb-16 lg:pb-0">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 bg-surface-container-lowest border-b border-border">
            <div class="max-w-7xl mx-auto px-4 lg:px-6 h-16 flex items-center gap-4">
                {{-- Logo --}}
                <a href="{{ route('member.dashboard') }}" class="flex items-center gap-2 flex-shrink-0">
                    <div class="w-9 h-9 bg-primary-container rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-on-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <span class="hidden sm:block font-heading font-bold text-lg text-primary">Pustanova</span>
                </a>

                {{-- Desktop Nav Links --}}
                <nav class="hidden lg:flex items-center gap-1 ml-6">
                    @php
                        $memberNav = [
                            ['route' => 'member.dashboard', 'label' => 'Beranda'],
                            ['route' => 'member.catalog.index', 'label' => 'Katalog'],
                            ['route' => 'member.loans.index', 'label' => 'Pinjaman'],
                        ];
                    @endphp
                    @foreach ($memberNav as $nav)
                        <a
                            href="{{ route($nav['route']) }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($nav['route'] . '*') ? 'bg-primary-fixed text-primary' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        >
                            {{ $nav['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex-1"></div>

                {{-- User Menu --}}
                <div class="flex items-center gap-2" x-data="{ open: false }">
                    <div class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-surface-container transition-colors">
                            <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center">
                                <span class="text-sm font-semibold text-on-primary">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <span class="hidden sm:block text-sm font-medium text-on-surface">{{ auth()->user()->name }}</span>
                        </button>

                        <div
                            x-show="open"
                            @click.away="open = false"
                            x-transition
                            class="absolute right-0 mt-2 w-48 bg-surface-container-lowest rounded-lg shadow-dropdown border border-outline-variant py-1 z-50"
                        >
                            <a href="{{ route('member.profile.edit') }}" class="block px-4 py-2 text-sm text-on-surface hover:bg-surface-container transition-colors">
                                Profil Saya
                            </a>
                            <hr class="my-1 border-border">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-error hover:bg-error-container/50 transition-colors">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1">
            <div class="max-w-7xl mx-auto px-4 lg:px-6 py-6">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="mb-4 p-4 bg-success-light rounded-lg border border-success/20">
                        <p class="text-sm font-medium text-success">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 p-4 bg-error-container rounded-lg border border-error/20">
                        <p class="text-sm font-medium text-on-error-container">{{ session('error') }}</p>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>

        {{-- Bottom Navigation (Mobile) --}}
        <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-30 bg-surface-container-lowest border-t border-border safe-area-bottom">
            <div class="flex items-center justify-around h-16">
                @php
                    $bottomNav = [
                        ['route' => 'member.dashboard', 'label' => 'Beranda', 'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
                        ['route' => 'member.catalog.index', 'label' => 'Katalog', 'icon' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25'],
                        ['route' => 'member.loans.index', 'label' => 'Pinjaman', 'icon' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z'],
                        ['route' => 'member.profile.edit', 'label' => 'Profil', 'icon' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z'],
                    ];
                @endphp
                @foreach ($bottomNav as $nav)
                    @php $isActive = request()->routeIs($nav['route'] . '*'); @endphp
                    <a href="{{ route($nav['route']) }}" class="flex flex-col items-center gap-1 py-1 min-w-[64px] {{ $isActive ? 'text-accent' : 'text-on-surface-variant' }}">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="{{ $isActive ? '2' : '1.5' }}" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon'] }}" />
                        </svg>
                        <span class="text-[10px] font-medium">{{ $nav['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>
    </div>
</x-app-layout>
