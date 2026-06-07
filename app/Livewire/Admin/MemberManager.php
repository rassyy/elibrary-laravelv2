<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Kelola Anggota — Pustanova')]
class MemberManager extends Component
{
    use WithPagination;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'status', history: true)]
    public string $filterStatus = '';

    public int $perPage = 15;

    // ── View detail modal ──
    public ?int $viewingId = null;
    public ?User $viewingMember = null;

    // ── Flash ──
    public ?string $flashMessage = null;
    public string $flashType = 'success';

    public function updatedSearch(): void  { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }

    // ── Toggle block/active ──
    public function toggleStatus(int $id): void
    {
        $member = User::members()->find($id);
        if (!$member) return;

        $newStatus = $member->status === 'active' ? 'blocked' : 'active';
        $member->update(['status' => $newStatus]);

        $label = $newStatus === 'active' ? 'diaktifkan' : 'diblokir';
        $this->flash("Anggota \"{$member->name}\" berhasil {$label}.", 'success');
    }

    // ── View member detail ──
    public function viewMember(int $id): void
    {
        $this->viewingMember = User::with(['activeLoans.book', 'unpaidFines'])->find($id);
        $this->viewingId = $id;
    }

    public function closeDetail(): void
    {
        $this->viewingId     = null;
        $this->viewingMember = null;
    }

    private function flash(string $message, string $type = 'success'): void
    {
        $this->flashMessage = $message;
        $this->flashType    = $type;
    }

    #[Computed]
    public function members(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return User::members()
            ->withCount(['loans', 'activeLoans', 'unpaidFines'])
            ->withSum(['unpaidFines as total_unpaid_fines' => fn ($q) => $q], 'amount')
            ->when($this->search !== '', fn ($q) => $q->where(function ($q2) {
                $q2->where('name', 'like', "%{$this->search}%")
                   ->orWhere('email', 'like', "%{$this->search}%")
                   ->orWhere('phone', 'like', "%{$this->search}%");
            }))
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->latest()
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.admin.member-manager', [
            'header' => 'Kelola Anggota',
        ]);
    }
}
