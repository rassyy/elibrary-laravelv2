<?php

namespace App\Livewire\Admin;

use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Laporan — Pustanova')]
class ReportDashboard extends Component
{
    public string $period = 'month'; // week | month | year

    // ── Summary Stats ──
    #[Computed]
    public function summaryStats(): array
    {
        $from = $this->periodStart();
        $to   = Carbon::today()->endOfDay();

        return [
            'total_books'       => Book::count(),
            'total_ebooks'      => Book::ebook()->count(),
            'total_physical'    => Book::physical()->count(),
            'total_members'     => User::members()->count(),
            'active_members'    => User::members()->active()->count(),
            'blocked_members'   => User::members()->where('status', 'blocked')->count(),
            'total_loans'       => Loan::count(),
            'loans_this_period' => Loan::where('borrowed_at', '>=', $from)->count(),
            'active_loans'      => Loan::whereIn('status', ['active', 'overdue'])->count(),
            'overdue_loans'     => Loan::where('status', 'overdue')->count(),
            'returned_loans'    => Loan::returned()->count(),
            'total_fines'       => (float) Fine::sum('amount'),
            'collected_fines'   => (float) Fine::paid()->sum('amount'),
            'unpaid_fines'      => (float) Fine::unpaid()->sum('amount'),
            'fines_this_period' => (float) Fine::where('created_at', '>=', $from)->sum('amount'),
        ];
    }

    // ── Loan trend per day (last N days) ──
    #[Computed]
    public function loanTrend(): array
    {
        $days = match($this->period) {
            'week'  => 7,
            'month' => 30,
            'year'  => 12,
            default => 30,
        };

        $data = [];

        if ($this->period === 'year') {
            // Per bulan (12 bulan terakhir)
            for ($i = 11; $i >= 0; $i--) {
                $month = Carbon::today()->startOfMonth()->subMonths($i);
                $count = Loan::whereYear('borrowed_at', $month->year)
                    ->whereMonth('borrowed_at', $month->month)
                    ->count();
                $data[] = [
                    'label' => $month->isoFormat('MMM YY'),
                    'value' => $count,
                ];
            }
        } else {
            // Per hari
            for ($i = $days - 1; $i >= 0; $i--) {
                $day   = Carbon::today()->subDays($i);
                $count = Loan::whereDate('borrowed_at', $day)->count();
                $data[] = [
                    'label' => $day->format('d/m'),
                    'value' => $count,
                ];
            }
        }

        return $data;
    }

    // ── Top 10 most borrowed books ──
    #[Computed]
    public function topBooks(): \Illuminate\Database\Eloquent\Collection
    {
        return Book::withCount(['loans' => fn ($q) => $q->where('borrowed_at', '>=', $this->periodStart())])
            ->orderByDesc('loans_count')
            ->limit(10)
            ->get();
    }

    // ── Top 5 most active members ──
    #[Computed]
    public function topMembers(): \Illuminate\Database\Eloquent\Collection
    {
        return User::members()
            ->withCount(['loans' => fn ($q) => $q->where('borrowed_at', '>=', $this->periodStart())])
            ->orderByDesc('loans_count')
            ->limit(5)
            ->get();
    }

    // ── Loans per category ──
    #[Computed]
    public function loansByCategory(): \Illuminate\Database\Eloquent\Collection
    {
        return \App\Models\Category::withCount([
                'books',
                'books as loans_count' => fn ($q) => $q->join('loans', 'books.id', '=', 'loans.book_id')
                    ->where('loans.borrowed_at', '>=', $this->periodStart())
                    ->select(\DB::raw('count(loans.id)')),
            ])
            ->orderByDesc('loans_count')
            ->get();
    }

    // ── Recent loans (last 10) ──
    #[Computed]
    public function recentLoans(): \Illuminate\Database\Eloquent\Collection
    {
        return Loan::with(['user', 'book'])
            ->latest('borrowed_at')
            ->limit(10)
            ->get();
    }

    // ── Recent fines (last 10) ──
    #[Computed]
    public function recentFines(): \Illuminate\Database\Eloquent\Collection
    {
        return Fine::with(['user', 'loan.book'])
            ->latest()
            ->limit(10)
            ->get();
    }

    private function periodStart(): Carbon
    {
        return match($this->period) {
            'week'  => Carbon::today()->subDays(6)->startOfDay(),
            'month' => Carbon::today()->startOfMonth(),
            'year'  => Carbon::today()->startOfYear(),
            default => Carbon::today()->startOfMonth(),
        };
    }

    public function render()
    {
        return view('livewire.admin.report-dashboard', [
            'header' => 'Laporan',
        ]);
    }
}
