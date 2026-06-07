<?php

namespace App\Livewire\Admin;

use App\Models\Book;
use App\Models\Category;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Kelola Buku — Pustanova')]
class BookManager extends Component
{
    use WithPagination;

    // ── Filter & Search (synced to URL for shareability) ──

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'type', history: true)]
    public string $filterType = '';

    #[Url(as: 'category', history: true)]
    public string $filterCategory = '';

    #[Url(as: 'sort', history: true)]
    public string $sortField = 'created_at';

    #[Url(as: 'dir', history: true)]
    public string $sortDirection = 'desc';

    public int $perPage = 10;

    // ── Confirm Delete Modal ──
    public ?int $confirmDeleteId = null;
    public string $confirmDeleteTitle = '';

    // ── Flash notification ──
    public ?string $flashMessage = null;
    public string $flashType = 'success'; // success | error

    // ── Computed: Categories for filter dropdown ──
    #[Computed]
    public function categories(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::orderBy('name')->get(['id', 'name']);
    }

    // ── Sort toggle ──
    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    // ── Reset filters ──
    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterType = '';
        $this->filterCategory = '';
        $this->sortField = 'created_at';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    // ── Watch: reset pagination when filters change ──
    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterType(): void   { $this->resetPage(); }
    public function updatedFilterCategory(): void { $this->resetPage(); }

    // ── Confirm delete: show modal ──
    public function confirmDelete(int $id, string $title): void
    {
        $this->confirmDeleteId = $id;
        $this->confirmDeleteTitle = $title;
    }

    // ── Cancel delete ──
    public function cancelDelete(): void
    {
        $this->confirmDeleteId = null;
        $this->confirmDeleteTitle = '';
    }

    // ── Execute soft delete ──
    public function deleteBook(): void
    {
        if (!$this->confirmDeleteId) return;

        $book = Book::find($this->confirmDeleteId);

        if (!$book) {
            $this->flashMessage = 'Buku tidak ditemukan.';
            $this->flashType = 'error';
            $this->confirmDeleteId = null;
            return;
        }

        // Cegah hapus jika masih ada pinjaman aktif
        if ($book->activeLoans()->exists()) {
            $this->flashMessage = "Buku \"{$book->title}\" tidak dapat dihapus karena masih ada pinjaman aktif.";
            $this->flashType = 'error';
            $this->confirmDeleteId = null;
            $this->confirmDeleteTitle = '';
            return;
        }

        $bookTitle = $book->title;
        $book->delete();

        $this->flashMessage = "Buku \"{$bookTitle}\" berhasil dihapus.";
        $this->flashType = 'success';
        $this->confirmDeleteId = null;
        $this->confirmDeleteTitle = '';
    }

    // ── Main query ──
    #[Computed]
    public function books(): \Illuminate\Pagination\LengthAwarePaginator
    {
        $allowedSorts = ['title', 'author', 'type', 'stock', 'total_borrowed', 'created_at'];
        $sortField = in_array($this->sortField, $allowedSorts) ? $this->sortField : 'created_at';
        $sortDir   = $this->sortDirection === 'asc' ? 'asc' : 'desc';

        return Book::with('category')
            ->when($this->search !== '', fn ($q) => $q->search($this->search))
            ->when($this->filterType !== '', fn ($q) => $q->where('type', $this->filterType))
            ->when($this->filterCategory !== '', fn ($q) => $q->where('category_id', $this->filterCategory))
            ->orderBy($sortField, $sortDir)
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.admin.book-manager', [
            'header' => 'Kelola Buku',
        ]);
    }
}
