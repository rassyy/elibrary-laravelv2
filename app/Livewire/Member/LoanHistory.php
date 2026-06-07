<?php

namespace App\Livewire\Member;

use App\Models\Loan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.member')]
#[Title('Riwayat Pinjaman — Pustanova')]
class LoanHistory extends Component
{
    use WithPagination;

    #[Url(as: 'status', history: true)]
    public string $filterStatus = '';

    public int $perPage = 10;

    public function updatedFilterStatus(): void { $this->resetPage(); }

    #[Computed]
    public function loans(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Loan::with(['book.category', 'fine'])
            ->where('user_id', auth()->id())
            ->when($this->filterStatus === 'active', fn ($q) => $q->whereIn('status', ['active', 'overdue']))
            ->when($this->filterStatus === 'overdue', fn ($q) => $q->overdue())
            ->when($this->filterStatus === 'returned', fn ($q) => $q->returned())
            ->latest('borrowed_at')
            ->paginate($this->perPage);
    }

    #[Computed]
    public function stats(): array
    {
        $userId = auth()->id();
        return [
            'total'    => Loan::where('user_id', $userId)->count(),
            'active'   => Loan::where('user_id', $userId)->whereIn('status', ['active', 'overdue'])->count(),
            'overdue'  => Loan::where('user_id', $userId)->where('status', 'overdue')->count(),
            'returned' => Loan::where('user_id', $userId)->where('status', 'returned')->count(),
        ];
    }

    public function render()
    {
        return view('livewire.member.loan-history');
    }
}
