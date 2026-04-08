<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with('category')->get();

        return view('dashboard.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('dashboard.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string',
            'category_id'  => 'required|exists:categories,id',
            'author'       => 'required|string',
            'synopsis'     => 'nullable|string',
            'book_code'    => 'required|unique:books,book_code',
            'stock'        => 'required|integer|min:0',
            'book_cover'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $cover = null;
        if ($request->hasFile('book_cover')) {
            $cover = $request->file('book_cover')->store('book_cover', 'public');
        }

        Book::create([
            'title'        => $request->title,
            'category_id'  => $request->category_id,
            'author'       => $request->author,
            'synopsis'     => $request->synopsis,
            'book_code'    => $request->book_code,
            'stock'        => $request->stock,
            'book_status'  => $request->stock > 0 ? 'available' : 'borrowed',
            'book_cover'   => $cover,
        ]);

        return redirect('/books')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();

        return view('dashboard.books.edit', compact('book', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title'        => 'required|string',
            'category_id'  => 'required|exists:categories,id',
            'author'       => 'required|string',
            'synopsis'     => 'nullable|string',
            'book_code'    => 'required|unique:books,book_code,' . $book->id,
            'stock'        => 'required|integer|min:0',
            'book_cover'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('book_cover')) {
            if ($book->book_cover) {
                Storage::disk('public')->delete($book->book_cover);
            }

            $book->book_cover = $request->file('book_cover')
                ->store('book_cover', 'public');
        }

        $book->update([
            'title'        => $request->title,
            'category_id'  => $request->category_id,
            'author'       => $request->author,
            'synopsis'     => $request->synopsis,
            'book_code'    => $request->book_code,
            'stock'        => $request->stock,
            'book_status'  => $request->stock > 0 ? 'available' : 'borrowed',
            'book_cover'   => $book->book_cover,
        ]);

        return redirect('/books')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->book_cover) {
            Storage::disk('public')->delete($book->book_cover);
        }

        $book->delete();

        return redirect('/books')->with('success', 'Buku berhasil dihapus');
    }
}
