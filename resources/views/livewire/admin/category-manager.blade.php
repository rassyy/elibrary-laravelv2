<div>
    {{-- Flash --}}
    @if ($flashMessage)
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
            class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl border text-sm font-medium
                {{ $flashType === 'success' ? 'bg-success-light border-success/20 text-success' : 'bg-error-container border-error/20 text-on-error-container' }}">
            @if ($flashType === 'success')
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            @else
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
            @endif
            <span>{{ $flashMessage }}</span>
            <button wire:click="$set('flashMessage', null)" class="ml-auto opacity-60 hover:opacity-100">✕</button>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-heading text-xl font-bold text-on-surface">Kategori Buku</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Kelola kategori untuk mengorganisasi koleksi buku.</p>
        </div>
        <button
            wire:click="toggleCreateForm"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-accent hover:bg-secondary-container text-white text-sm font-semibold rounded-lg shadow-sm transition-all"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $showCreateForm ? 'M6 18 18 6M6 6l12 12' : 'M12 4.5v15m7.5-7.5h-15' }}" />
            </svg>
            {{ $showCreateForm ? 'Batal' : 'Tambah Kategori' }}
        </button>
    </div>

    {{-- Inline Create Form --}}
    @if ($showCreateForm)
        <div class="bg-surface-container-lowest rounded-xl border border-accent/30 shadow-card p-5 mb-5"
            x-data x-init="$el.scrollIntoView({ behavior: 'smooth', block: 'nearest' })">
            <h2 class="font-heading text-sm font-semibold text-on-surface mb-4 uppercase tracking-wide">Kategori Baru</h2>
            <form wire:submit.prevent="create" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input
                        wire:model="newName"
                        id="new-category-name"
                        type="text"
                        placeholder="Nama kategori (contoh: Teknologi, Fiksi...)"
                        autofocus
                        class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none"
                    >
                    @error('newName') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
                <div class="flex-1">
                    <input
                        wire:model="newDescription"
                        type="text"
                        placeholder="Deskripsi singkat (opsional)"
                        class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-neutral focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none"
                    >
                </div>
                <button type="submit"
                    class="px-5 py-2.5 bg-accent text-white text-sm font-semibold rounded-lg hover:bg-secondary-container transition-colors whitespace-nowrap">
                    <span wire:loading.remove wire:target="create">Simpan</span>
                    <span wire:loading wire:target="create">Menyimpan...</span>
                </button>
            </form>
        </div>
    @endif

    {{-- Categories Table --}}
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-card overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-outline-variant/40 bg-surface-container-low">
                    <th class="px-4 py-3 text-left font-semibold text-on-surface-variant">Nama Kategori</th>
                    <th class="px-4 py-3 text-left font-semibold text-on-surface-variant hidden sm:table-cell">Deskripsi</th>
                    <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Jumlah Buku</th>
                    <th class="px-4 py-3 text-center font-semibold text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($this->categories as $cat)
                    <tr wire:key="cat-{{ $cat->id }}" class="hover:bg-surface-container-low/50 transition-colors group">
                        <td class="px-4 py-3">
                            @if ($editingId === $cat->id)
                                <input
                                    wire:model="editName"
                                    type="text"
                                    class="w-full px-3 py-1.5 rounded-lg border border-accent bg-surface text-sm text-on-surface focus:ring-2 focus:ring-accent/20 outline-none"
                                >
                                @error('editName') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                            @else
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-primary-fixed/20 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-3.5 h-3.5 text-primary-container" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z"/>
                                        </svg>
                                    </div>
                                    <span class="font-semibold text-on-surface">{{ $cat->name }}</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden sm:table-cell">
                            @if ($editingId === $cat->id)
                                <input
                                    wire:model="editDescription"
                                    type="text"
                                    placeholder="Deskripsi (opsional)"
                                    class="w-full px-3 py-1.5 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none"
                                >
                            @else
                                <span class="text-on-surface-variant text-xs">{{ $cat->description ?? '—' }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $cat->books_count > 0 ? 'bg-accent/10 text-accent' : 'bg-surface-container text-neutral' }}">
                                {{ $cat->books_count }} buku
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                @if ($editingId === $cat->id)
                                    <button wire:click="saveEdit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-accent rounded-lg hover:bg-secondary-container transition-colors">
                                        <span wire:loading.remove wire:target="saveEdit">Simpan</span>
                                        <span wire:loading wire:target="saveEdit">...</span>
                                    </button>
                                    <button wire:click="cancelEdit"
                                        class="px-3 py-1.5 text-xs font-semibold text-on-surface-variant border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">
                                        Batal
                                    </button>
                                @else
                                    <button wire:click="startEdit({{ $cat->id }})"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-accent/10 hover:text-accent transition-colors opacity-60 group-hover:opacity-100"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                                        </svg>
                                    </button>
                                    <button wire:click="confirmDelete({{ $cat->id }}, '{{ addslashes($cat->name) }}')"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-error-container hover:text-error transition-colors opacity-60 group-hover:opacity-100"
                                        title="Hapus">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-12 text-center text-sm text-on-surface-variant">
                            Belum ada kategori. Tambahkan kategori pertama di atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Delete Confirm Modal --}}
    @if ($confirmDeleteId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            @keydown.escape.window="$wire.cancelDelete()">
            <div class="bg-surface-container-lowest rounded-2xl shadow-dropdown w-full max-w-sm p-6"
                x-data x-transition>
                <div class="w-12 h-12 rounded-full bg-error-container flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-error" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                    </svg>
                </div>
                <h3 class="font-heading text-lg font-bold text-on-surface text-center mb-2">Hapus Kategori?</h3>
                <p class="text-sm text-on-surface-variant text-center mb-6">
                    Kategori <strong class="text-on-surface">"{{ $confirmDeleteName }}"</strong> akan dihapus permanen.
                    Kategori yang memiliki buku tidak dapat dihapus.
                </p>
                <div class="flex gap-3">
                    <button wire:click="cancelDelete"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-on-surface border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">
                        Batal
                    </button>
                    <button wire:click="deleteCategory"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-error hover:bg-on-error-container rounded-lg transition-colors">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
