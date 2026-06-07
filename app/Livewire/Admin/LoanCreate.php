<?php

namespace App\Livewire\Admin;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Peminjaman Baru — Pustanova')]
class LoanCreate extends Component
{
    // ── Member autocomplete ──
    public string $memberSearch = '';
    public ?int   $selectedMemberId = null;
    public ?User  $selectedMember   = null;

    // ── Book autocomplete ──
    public string $bookSearch = '';
    public ?int   $selectedBookId = null;
    public ?Book  $selectedBook   = null;

    // ── Loan options ──
    public string $notes = '';

    // ── Result ──
    public ?string $successCode = null;
    public ?string $errorMessage = null;

    // ── Member search results ──
    #[Computed]
    public function memberResults(): \Illuminate\Database\Eloquent\Collection
    {
        if (strlen($this->memberSearch) < 2) {
            return collect();
        }

        return User::members()
            ->active()
            ->where(function ($q) {
                $q->where('name', 'like', "%{$this->memberSearch}%")
                  ->orWhere('email', 'like', "%{$this->memberSearch}%");
            })
            ->withCount('activeLoans')
            ->limit(6)
            ->get();
    }

    // ── Book search results (physical only, stock > 0) ──
    #[Computed]
    public function bookResults(): \Illuminate\Database\Eloquent\Collection
    {
        if (strlen($this->bookSearch) < 2) {
            return collect();
        }

        return Book::physical()
            ->where('stock', '>', 0)
            ->search($this->bookSearch)
            ->with('category')
            ->limit(6)
            ->get();
    }

    // ── Select member ──
    public function selectMember(int $id): void
    {
        $this->selectedMember   = User::withCount('activeLoans')->find($id);
        $this->selectedMemberId = $id;
        $this->memberSearch     = '';
        $this->errorMessage     = null;
    }

    public function clearMember(): void
    {
        $this->selectedMember   = null;
        $this->selectedMemberId = null;
        $this->memberSearch     = '';
    }

    // ── Select book ──
    public function selectBook(int $id): void
    {
        $this->selectedBook   = Book::with('category')->find($id);
        $this->selectedBookId = $id;
        $this->bookSearch     = '';
        $this->errorMessage   = null;
    }

    public function clearBook(): void
    {
        $this->selectedBook   = null;
        $this->selectedBookId = null;
        $this->bookSearch     = '';
    }

    // ── Due date preview ──
    #[Computed]
    public function dueDate(): string
    {
        $days = (int) config('library.loan_duration_days');

        return Carbon::today()
            ->addDays($days)
            ->isoFormat('D MMMM Y');
    }

    // ── Process loan ──
    public function processLoan(): void
    {
        $this->errorMessage = null;

        // Validasi member dipilih
        if (!$this->selectedMemberId) {
            $this->errorMessage = 'Pilih anggota terlebih dahulu.';
            return;
        }

        // Validasi buku dipilih
        if (!$this->selectedBookId) {
            $this->errorMessage = 'Pilih buku yang akan dipinjam.';
            return;
        }

        // Refresh data dari DB
        $member = User::withCount('activeLoans')->findOrFail($this->selectedMemberId);
        $book   = Book::lockForUpdate()->findOrFail($this->selectedBookId);

        // Cek status anggota
        if ($member->status !== 'active') {
            $this->errorMessage = 'Anggota ini sedang diblokir dan tidak dapat meminjam.';
            return;
        }

        // Cek kuota pinjaman
        $maxLoans = config('library.max_loans_per_member');
        if ($member->active_loans_count >= $maxLoans) {
            $this->errorMessage = "Anggota sudah mencapai batas maksimal {$maxLoans} pinjaman aktif.";
            return;
        }

        // Cek stok buku
        if ($book->type !== 'physical' || $book->stock <= 0) {
            $this->errorMessage = 'Buku tidak tersedia atau stok habis.';
            return;
        }

        // Buat pinjaman dalam transaksi DB
        \DB::transaction(function () use ($member, $book) {
            $days = (int) config('library.loan_duration_days');

            $loan = Loan::create([
                'user_id'    => $member->id,
                'book_id'    => $book->id,
                'admin_id'   => auth()->id(),
                'borrowed_at' => Carbon::today(),
                'due_at'     => Carbon::today()->addDays($days),
                'status'     => 'active',
                'notes'      => $this->notes !== '' ? trim($this->notes) : null,
            ]);

            // Kurangi stok
            $book->decrement('stock');

            // Log aktivitas
            ActivityLogger::log(
                'loan.created',
                "Peminjaman buku \"{$book->title}\" oleh {$member->name}",
                $loan,
                ['member_id' => $member->id, 'book_id' => $book->id, 'due_at' => $loan->due_at->toDateString()]
            );

            $this->successCode = $loan->transaction_code;
        });

        // Reset form
        $this->clearMember();
        $this->clearBook();
        $this->notes = '';
    }

    // ── Reset untuk pinjam berikutnya ──
    public function resetForm(): void
    {
        $this->successCode  = null;
        $this->errorMessage = null;
    }

    public function render()
    {
        return view('livewire.admin.loan-create', [
            'header' => 'Peminjaman Buku',
        ]);
    }
}
