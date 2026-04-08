<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index() {
        $totalUser = User::count();
        $totalBook = Book::count();
        $totalStock = Book::sum('stock');
        

        $borrowedBook = Transaction::where('status', 'borrowed')->count();

        return view('dashboard.home', compact(
            'totalUser',
            'totalBook',
            'borrowedBook',
            'totalStock'
        ));
    }
}
