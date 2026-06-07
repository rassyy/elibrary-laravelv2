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
#[Title('Dashboard — Pustanova')]
class Dashboard extends Component
{
    // ── Summary Stats ──
    #[Computed]
    public function summaryStats(): array
    {
        return [
            'total_books'   => Book::count(),
            'total_members' => User::members()->count(),
            'active_loans'  => Loan::active()->count(),
            'unpaid_fines'  => (float) Fine::unpaid()->sum('amount'),
        ];
    }

    // ── Loan trend per day (last 7 days) ──
    #[Computed]
    public function loanTrend(): array
    {
        $data = [];
        // Selalu 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {
            $day   = Carbon::today()->subDays($i);
            $count = Loan::whereDate('borrowed_at', $day)->count();
            $data[] = [
                'label' => $day->locale('id')->isoFormat('ddd'), // Sen, Sel, Rab, dll
                'value' => $count,
            ];
        }
        return $data;
    }

    // ── Top Books (3-5 items) ──
    #[Computed]
    public function topBooks(): \Illuminate\Database\Eloquent\Collection
    {
        return Book::withCount('loans')
            ->orderByDesc('loans_count')
            ->limit(3)
            ->get();
    }

    // ── Recent Activities (Logs) ──
    #[Computed]
    public function recentActivities(): array
    {
        $loans = Loan::with(['user', 'book'])->latest('updated_at')->limit(5)->get();
        $fines = Fine::with(['user'])->latest('created_at')->limit(3)->get();

        $activities = [];

        foreach ($loans as $loan) {
            if ($loan->status === 'returned' && $loan->returned_at) {
                $activities[] = [
                    'time' => $loan->returned_at,
                    'type' => 'return',
                    'message' => "<span class='font-semibold'>{$loan->user->name}</span> mengembalikan <i>{$loan->book->title}</i>"
                ];
            }
            $activities[] = [
                'time' => $loan->borrowed_at,
                'type' => 'borrow',
                'message' => "<span class='font-semibold'>{$loan->user->name}</span> meminjam <i>{$loan->book->title}</i>"
            ];
        }

        foreach ($fines as $fine) {
            $activities[] = [
                'time' => $fine->created_at,
                'type' => 'fine',
                'message' => "Sistem mencatat denda keterlambatan untuk <span class='font-semibold'>{$fine->user->name}</span> (Rp " . number_format($fine->amount, 0, ',', '.') . ")"
            ];
        }

        usort($activities, fn($a, $b) => $b['time'] <=> $a['time']);
        return array_slice($activities, 0, 5);
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'header' => 'Dashboard',
        ]);
    }
}
