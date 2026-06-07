<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Kategori — Pustanova')]
class CategoryManager extends Component
{
    // ── Inline Create Form ──
    public bool $showCreateForm = false;

    #[Rule('required|string|max:100|unique:categories,name')]
    public string $newName = '';

    #[Rule('nullable|string|max:500')]
    public string $newDescription = '';

    // ── Inline Edit State ──
    public ?int $editingId = null;

    #[Rule('required|string|max:100')]
    public string $editName = '';

    #[Rule('nullable|string|max:500')]
    public string $editDescription = '';

    // ── Confirm Delete ──
    public ?int $confirmDeleteId = null;
    public string $confirmDeleteName = '';

    // ── Flash ──
    public ?string $flashMessage = null;
    public string $flashType = 'success';

    // ── Categories with book count ──
    #[Computed]
    public function categories(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::withCount('books')->orderBy('name')->get();
    }

    // ── Toggle create form ──
    public function toggleCreateForm(): void
    {
        $this->showCreateForm = !$this->showCreateForm;
        $this->newName = '';
        $this->newDescription = '';
        $this->resetErrorBag();
    }

    // ── Create ──
    public function create(): void
    {
        $this->validateOnly('newName');
        $this->validateOnly('newDescription');

        Category::create([
            'name'        => trim($this->newName),
            'description' => $this->newDescription !== '' ? trim($this->newDescription) : null,
        ]);

        $this->flash("Kategori \"{$this->newName}\" berhasil ditambahkan.", 'success');
        $this->newName        = '';
        $this->newDescription = '';
        $this->showCreateForm = false;
    }

    // ── Start editing ──
    public function startEdit(int $id): void
    {
        $cat = Category::find($id);
        if (!$cat) return;

        $this->editingId      = $id;
        $this->editName       = $cat->name;
        $this->editDescription = $cat->description ?? '';
        $this->resetErrorBag();
    }

    // ── Cancel edit ──
    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->editName  = '';
        $this->editDescription = '';
        $this->resetErrorBag();
    }

    // ── Save edit ──
    public function saveEdit(): void
    {
        $this->validate([
            'editName' => "required|string|max:100|unique:categories,name,{$this->editingId}",
            'editDescription' => 'nullable|string|max:500',
        ]);

        $cat = Category::findOrFail($this->editingId);
        $cat->update([
            'name'        => trim($this->editName),
            'description' => $this->editDescription !== '' ? trim($this->editDescription) : null,
        ]);

        $this->flash("Kategori \"{$this->editName}\" berhasil diperbarui.", 'success');
        $this->cancelEdit();
    }

    // ── Confirm delete ──
    public function confirmDelete(int $id, string $name): void
    {
        $this->confirmDeleteId   = $id;
        $this->confirmDeleteName = $name;
    }

    public function cancelDelete(): void
    {
        $this->confirmDeleteId   = null;
        $this->confirmDeleteName = '';
    }

    // ── Execute delete ──
    public function deleteCategory(): void
    {
        $cat = Category::withCount('books')->find($this->confirmDeleteId);

        if (!$cat) {
            $this->cancelDelete();
            return;
        }

        if ($cat->books_count > 0) {
            $this->flash("Kategori \"{$cat->name}\" tidak dapat dihapus karena memiliki {$cat->books_count} buku.", 'error');
            $this->cancelDelete();
            return;
        }

        $name = $cat->name;
        $cat->delete();
        $this->flash("Kategori \"{$name}\" berhasil dihapus.", 'success');
        $this->cancelDelete();
    }

    private function flash(string $message, string $type = 'success'): void
    {
        $this->flashMessage = $message;
        $this->flashType    = $type;
    }

    public function render()
    {
        return view('livewire.admin.category-manager', [
            'header' => 'Kategori',
        ]);
    }
}
