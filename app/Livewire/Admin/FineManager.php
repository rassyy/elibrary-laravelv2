<?php

namespace App\Livewire\Admin;

use App\Models\Fine;
use App\Services\ActivityLogger;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Denda — Pustanova')]
class FineManager extends Component
{
    use WithPagination;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'status', history: true)]
    public string $filterStatus = 'unpaid'; // default: belum bayar

    public int $perPage = 15;

    // ── Pay modal ──
    public ?int  $payFineId   = null;
    public ?Fine $payFineFine = null;

    // ── Flash ──
    public ?string $flashMessage = null;
    public string  $flashType    = 'success';

    public function updatedSearch(): void      { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }

    #[Computed]
    public function fines(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Fine::with(['user', 'loan.book'])
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->search !== '', fn ($q) => $q->where(function ($q2) {
                $q2->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$this->search}%"))
                   ->orWhereHas('loan', fn ($l) => $l->where('transaction_code', 'like', "%{$this->search}%"));
            }))
            ->latest()
            ->paginate($this->perPage);
    }

    #[Computed]
    public function totalUnpaid(): float
    {
        return (float) Fine::unpaid()->sum('amount');
    }

    // ── Open pay modal ──
    public function openPay(int $fineId): void
    {
        $this->payFineFine = Fine::with(['user', 'loan.book'])->find($fineId);
        $this->payFineId   = $fineId;
    }

    public function cancelPay(): void
    {
        $this->payFineId   = null;
        $this->payFineFine = null;
    }

    // ── Mark as paid ──
    public function markPaid(): void
    {
        $fine = Fine::find($this->payFineId);

        if (!$fine || $fine->status === 'paid') {
            $this->flash('Denda sudah lunas atau tidak ditemukan.', 'error');
            $this->cancelPay();
            return;
        }

        $fine->update([
            'status'  => 'paid',
            'paid_at' => Carbon::today(),
            'paid_to' => auth()->id(),
        ]);

        ActivityLogger::log(
            'fine.paid',
            "Denda anggota \"{$fine->user?->name}\" sebesar Rp " . number_format($fine->amount, 0, ',', '.') . " dilunasi",
            $fine,
            ['loan_id' => $fine->loan_id, 'amount' => $fine->amount]
        );

        $member = $fine->user;
        $this->flash("Denda anggota \"{$member?->name}\" sebesar Rp " . number_format($fine->amount, 0, ',', '.') . " berhasil dilunasi.", 'success');
        $this->cancelPay();
    }

    private function flash(string $message, string $type = 'success'): void
    {
        $this->flashMessage = $message;
        $this->flashType    = $type;
    }

    public function render()
    {
        return view('livewire.admin.fine-manager', [
            'header' => 'Manajemen Denda',
        ]);
    }
}
