<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('dashboard.categories.index', compact('categories'));
    }

    public function create()
    {
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required'
        ]);

        Category::create($request->all());
        return redirect('/categories');
    }

    public function edit(Category $kategori)
    {

    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'category_name' => 'required'
        ]);

        $kategori->update($request->all());
        
    }

    public function destroy($id)
    {
        $categories = Category::findOrFail($id);

        $categories->delete();

        return redirect('/categories')->with('success', 'Kategori berhasil dihapus');
    }

}
