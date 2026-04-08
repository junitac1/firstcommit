<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $data = Transaction::with(['user', 'book'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('book', function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->get();

        return view('dashboard.transaction.index', compact('data', 'search', 'status'));
    }

    public function create()
    {
        $users = User::all();
        $books = Book::all();
        return view('dashboard.transaction.create', compact('users','books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'deadline' => 'required|date'
        ]);

        DB::transaction(function () use ($request) {

            $book = Book::findOrFail($request->book_id);

            if ($book->stock <= 0) {
                abort(400, 'Buku tidak tersedia');
            }

            Transaction::create([
                'user_id' => $request->user_id,
                'book_id' => $book->id,
                'borrow_date' => now(),
                'deadline' => $request->deadline,
                'status' => 'borrowed'
            ]);

            $book->decrement('stock');

            $book->update([
                'book_status' => $book->fresh()->stock > 0
                    ? 'available'
                    : 'borrowed'
            ]);
        });

        return redirect('/transaction')->with('success', 'Peminjaman berhasil disimpan');
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('transaction.edit', compact('transaction'));
    }

    public function update($id)
    {
        DB::transaction(function () use ($id) {

            $transaction = Transaction::with('book')->findOrFail($id);

            if ($transaction->status === 'returned') {
                abort(400, 'Buku sudah dikembalikan');
            }

            $transaction->update([
                'status' => 'returned'
            ]);

            $transaction->book->increment('stock');

            $transaction->book->update([
                'book_status' => 'available'
            ]);
        });

        return redirect('/transaction')->with('success', 'Buku berhasil dikembalikan');
    }



    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $transaction = Transaction::with('book')->findOrFail($id);

            if ($transaction->status === 'borrowed') {
                $transaction->book->increment('stock');

                $transaction->book->update([
                    'book_status' => 'available'
                ]);
            }

            $transaction->delete();
        });

        return back()->with('success', 'Transaksi berhasil dihapus dan stok disesuaikan');
    }

}

