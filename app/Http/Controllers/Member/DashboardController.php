<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Pinjaman aktif (max 5)
        $activeLoans = $user->activeLoans()
            ->with('book')
            ->orderBy('due_at', 'asc')
            ->take(5)
            ->get();
            
        // Rekomendasi (buku paling sering dipinjam)
        $recommendedBooks = Book::with('category')
            ->orderBy('total_borrowed', 'desc')
            ->take(8)
            ->get();

        return view('pages.member.dashboard', compact('user', 'activeLoans', 'recommendedBooks'));
    }
}
