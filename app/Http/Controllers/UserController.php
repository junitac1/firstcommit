<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->query('search');
        $category = $request->query('category');

        // Ambil data buku
        $books = Book::with('category')
            ->when($search, function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            })
            ->when($category, function ($q) use ($category) {
                $q->where('category_id', $category);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(8)
            ->withQueryString(); // biar search & filter kebawa pagination

        // Ambil semua kategori
        $categories = Category::orderBy('category_name')->get();

        return view('user.page.allbooks', compact('books', 'categories'));
    }

    public function detail($id)
    {
        $book = Book::with('category')->findOrFail($id);
        
        return view('user.page.details', compact('book'));
    }

    

    public function borrowForm($id)
    {
        $book = Book::findOrFail($id);

        if ($book->stock <= 0) {
            return redirect()->route('books.detail', $id)
                ->with('error', 'Buku tidak tersedia');
        }

        return view('user.page.transaction', compact('book'));
    }

    public function borrowStore(Request $request, $id)
    {
        $request->validate([
            'deadline' => 'required|date|after_or_equal:today'
        ]);

        $user = auth()->user();
        $book = Book::findOrFail($id);

        if ($book->stock <= 0) {
            return redirect()->route('books.detail', $id)
                ->with('error', 'Buku tidak tersedia');
        }

        DB::transaction(function () use ($user, $book, $request) {

            Transaction::create([
                'user_id'     => $user->id,
                'book_id'     => $book->id,
                'borrow_date' => now(),
                'deadline'    => $request->deadline,
                'status'      => 'borrowed'
            ]);

            $book->decrement('stock');

            $book->update([
                'book_status' => $book->stock > 0
                    ? 'available'
                    : 'borrowed'
            ]);
        });

        return redirect()->route('home.allbooks')
            ->with('success', 'Buku berhasil dipinjam');
    }

    public function history(Request $request)
    {
        $status = $request->query('status');

        $transactions = Transaction::with('book')
            ->where('user_id', Auth::id())
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderBy('borrow_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('user.page.history', compact('transactions', 'status'));
    }



}
