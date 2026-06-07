<?php

namespace App\Livewire\Member;

use App\Models\Book;
use App\Models\Category;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.member')]
#[Title('Katalog Buku — Pustanova')]
class CatalogGrid extends Component
{
    use WithPagination;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'cat', history: true)]
    public string $filterCategory = '';

    #[Url(as: 'type', history: true)]
    public string $filterType = '';

    public int $perPage = 12;

    // ── Detail modal ──
    public ?int  $detailBookId = null;
    public ?Book $detailBook   = null;

    public function updatedSearch(): void         { $this->resetPage(); }
    public function updatedFilterCategory(): void { $this->resetPage(); }
    public function updatedFilterType(): void     { $this->resetPage(); }

    #[Computed]
    public function books(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Book::with('category')
            ->when($this->search !== '', fn ($q) => $q->search($this->search))
            ->when($this->filterCategory !== '', fn ($q) => $q->where('category_id', $this->filterCategory))
            ->when($this->filterType === 'physical', fn ($q) => $q->physical())
            ->when($this->filterType === 'ebook', fn ($q) => $q->ebook())
            ->when($this->filterType === 'available', fn ($q) => $q->available())
            ->orderBy('title')
            ->paginate($this->perPage);
    }

    #[Computed]
    public function categories(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::orderBy('name')->get();
    }

    public function openDetail(int $id): void
    {
        $this->detailBook   = Book::with('category')->find($id);
        $this->detailBookId = $id;
    }

    public function closeDetail(): void
    {
        $this->detailBookId = null;
        $this->detailBook   = null;
    }

    public function clearFilters(): void
    {
        $this->search         = '';
        $this->filterCategory = '';
        $this->filterType     = '';
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.member.catalog-grid');
    }
}
