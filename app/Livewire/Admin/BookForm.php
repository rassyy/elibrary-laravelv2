<?php

namespace App\Livewire\Admin;

use App\Models\Book;
use App\Models\Category;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class BookForm extends Component
{
    // ── Mode: create | edit ──
    public ?int $bookId = null;
    public bool $isEdit = false;

    // ── Form Fields ──

    #[Rule('required|string|max:255')]
    public string $title = '';

    #[Rule('required|string|max:255')]
    public string $author = '';

    #[Rule('required|exists:categories,id')]
    public string $category_id = '';

    #[Rule('nullable|string|max:20')]
    public string $isbn = '';

    #[Rule('nullable|string|max:5000')]
    public string $description = '';

    #[Rule('required|in:physical,ebook')]
    public string $type = 'physical';

    #[Rule('nullable|url|max:2048')]
    public string $cover_url = '';

    // Physical-only fields
    #[Rule('required_if:type,physical|nullable|integer|min:0|max:9999')]
    public string $stock = '';

    #[Rule('nullable|string|max:50')]
    public string $shelf_location = '';

    // Ebook-only field
    #[Rule('required_if:type,ebook|nullable|url|max:2048')]
    public string $file_url = '';

    // ── Computed: Categories ──
    #[Computed]
    public function categories(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::orderBy('name')->get(['id', 'name']);
    }

    // ── Mount: load book data if editing ──
    public function mount(?int $bookId = null): void
    {
        if ($bookId) {
            $book = Book::findOrFail($bookId);
            $this->bookId      = $book->id;
            $this->isEdit      = true;
            $this->title       = $book->title;
            $this->author      = $book->author;
            $this->category_id = (string) $book->category_id;
            $this->isbn        = $book->isbn ?? '';
            $this->description = $book->description ?? '';
            $this->type        = $book->type;
            $this->stock       = (string) ($book->stock ?? '');
            $this->shelf_location = $book->shelf_location ?? '';
            $this->file_url    = $book->file_url ?? '';
            $this->cover_url   = $book->cover_url ?? '';
        }
    }

    // ── When type changes, clear irrelevant fields ──
    public function updatedType(string $value): void
    {
        if ($value === 'ebook') {
            $this->stock          = '';
            $this->shelf_location = '';
        } else {
            $this->file_url = '';
        }
    }

    // ── Save (create or update) ──
    public function save(): void
    {
        $this->validate();

        $data = [
            'title'          => trim($this->title),
            'author'         => trim($this->author),
            'category_id'    => (int) $this->category_id,
            'isbn'           => $this->isbn !== '' ? trim($this->isbn) : null,
            'description'    => $this->description !== '' ? trim($this->description) : null,
            'type'           => $this->type,
            'stock'          => $this->type === 'physical' ? (int) $this->stock : 0,
            'shelf_location' => $this->type === 'physical' && $this->shelf_location !== ''
                                ? trim($this->shelf_location) : null,
            'file_url'       => $this->type === 'ebook' && $this->file_url !== ''
                                ? trim($this->file_url) : null,
            'cover_url'      => $this->cover_url !== '' ? trim($this->cover_url) : null,
        ];

        if ($this->isEdit) {
            Book::findOrFail($this->bookId)->update($data);
            session()->flash('success', "Buku \"{$this->title}\" berhasil diperbarui.");
        } else {
            Book::create($data);
            session()->flash('success', "Buku \"{$this->title}\" berhasil ditambahkan.");
        }

        $this->redirect(route('admin.books.index'));
    }

    // ── Cancel → back to list ──
    public function cancel(): void
    {
        $this->redirect(route('admin.books.index'));
    }

    public function render()
    {
        return view('livewire.admin.book-form', [
            'header' => $this->isEdit ? 'Edit Buku' : 'Tambah Buku',
            'title'  => ($this->isEdit ? 'Edit Buku' : 'Tambah Buku') . ' — Pustanova',
        ]);
    }
}
