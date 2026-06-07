<?php

namespace App\Livewire\Admin;

use App\Models\Fine;
use App\Models\Loan;
use App\Services\ActivityLogger;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Pengembalian Buku — Pustanova')]
class ReturnManager extends Component
{
    use WithPagination;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'status', history: true)]
    public string $filterStatus = 'active'; // default: tampilkan yang belum kembali

    public int $perPage = 15;

    // ── Confirm return modal ──
    public ?int   $confirmReturnId   = null;
    public ?Loan  $confirmReturnLoan = null;

    // ── Flash ──
    public ?string $flashMessage = null;
    public string  $flashType    = 'success';

    public function updatedSearch(): void      { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }

    #[Computed]
    public function loans(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Loan::with(['user', 'book', 'fine'])
            ->when($this->filterStatus === 'overdue', fn ($q) => $q->overdue())
            ->when($this->filterStatus === 'active', fn ($q) => $q->whereIn('status', ['active', 'overdue']))
            ->when($this->filterStatus === 'returned', fn ($q) => $q->returned())
            ->when($this->filterStatus === '', fn ($q) => $q) // all
            ->when($this->search !== '', fn ($q) => $q->where(function ($q2) {
                $q2->where('transaction_code', 'like', "%{$this->search}%")
                   ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$this->search}%"))
                   ->orWhereHas('book', fn ($b) => $b->where('title', 'like', "%{$this->search}%"));
            }))
            ->latest('borrowed_at')
            ->paginate($this->perPage);
    }

    // ── Open return modal ──
    public function openReturn(int $loanId): void
    {
        $this->confirmReturnLoan = Loan::with(['user', 'book'])->find($loanId);
        $this->confirmReturnId   = $loanId;
    }

    public function cancelReturn(): void
    {
        $this->confirmReturnId   = null;
        $this->confirmReturnLoan = null;
    }

    // ── Execute return ──
    public function processReturn(): void
    {
        $loan = Loan::with(['book', 'user'])->findOrFail($this->confirmReturnId);

        if (!in_array($loan->status, ['active', 'overdue'])) {
            $this->flash('Buku ini sudah dikembalikan.', 'error');
            $this->cancelReturn();
            return;
        }

        \DB::transaction(function () use ($loan) {
            $today = Carbon::today();

            // Hitung keterlambatan
            $overdueDays = max(0, (int) $loan->due_at->diffInDays($today, false) * -1);
            // diffInDays dengan false: negatif = sudah lewat
            $overdueDays = $loan->due_at->isPast()
                ? (int) $loan->due_at->diffInDays($today)
                : 0;

            // Update loan
            $loan->update([
                'returned_at' => $today,
                'status'      => 'returned',
            ]);

            // Kembalikan stok
            $loan->book->increment('stock');

            // Buat denda jika ada keterlambatan
            if ($overdueDays > 0) {
                $fineAmount = $overdueDays * config('library.fine_per_day');

                $fine = Fine::create([
                    'loan_id'     => $loan->id,
                    'user_id'     => $loan->user_id,
                    'overdue_days' => $overdueDays,
                    'amount'      => $fineAmount,
                    'status'      => 'unpaid',
                ]);

                ActivityLogger::log(
                    'loan.returned',
                    "Buku \"{$loan->book->title}\" dikembalikan oleh {$loan->user->name} — terlambat {$overdueDays} hari",
                    $loan,
                    ['overdue_days' => $overdueDays, 'fine_amount' => $fineAmount]
                );

                $fineFormatted = number_format($fineAmount, 0, ',', '.');
                $this->flash("Buku dikembalikan. Denda {$overdueDays} hari = Rp {$fineFormatted} (belum dibayar).", 'success');
            } else {
                ActivityLogger::log(
                    'loan.returned',
                    "Buku \"{$loan->book->title}\" dikembalikan tepat waktu oleh {$loan->user->name}",
                    $loan
                );
                $this->flash("Buku \"{$loan->book->title}\" berhasil dikembalikan tepat waktu.", 'success');
            }
        });

        $this->cancelReturn();
    }

    private function flash(string $message, string $type = 'success'): void
    {
        $this->flashMessage = $message;
        $this->flashType    = $type;
    }

    public function render()
    {
        return view('livewire.admin.return-manager', [
            'header' => 'Pengembalian Buku',
        ]);
    }
}
