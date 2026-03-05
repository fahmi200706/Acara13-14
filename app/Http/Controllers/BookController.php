<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Menampilkan semua buku beserta kategorinya
     */
    public function index()
    {
        // 🔥 EAGER LOADING: ambil buku beserta relasi category-nya
        $books = Book::with('category')->get();
        return view('books.index', compact('books'));
    }

    /**
     * Menampilkan form tambah buku
     */
    public function create()
    {
        // Ambil semua kategori untuk dropdown
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Menyimpan buku baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3',
            'author' => 'required',
            'year' => 'nullable|integer',
            'category_id' => 'required|exists:categories,id'
        ]);

        Book::create($request->all());
        return redirect('/books')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * 🔥 CONTOH PEMANFAATAN RELASI
     * Menampilkan detail buku beserta kategorinya
     */
    public function show($id)
    {
        // Cara 1: dengan with()
        $book = Book::with('category')->find($id);

        // Cara 2: panggil relasi di view nanti
        // $book = Book::find($id);
        // Di view: $book->category->name

        return view('books.show', compact('book'));
    }

    /**
     * Menampilkan form edit buku
     */
    public function edit($id)
    {
        $book = Book::find($id);
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Mengupdate buku
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:3',
            'author' => 'required',
            'year' => 'nullable|integer',
            'category_id' => 'required|exists:categories,id'
        ]);

        $book = Book::find($id);
        $book->update($request->all());

        return redirect('/books')->with('success', 'Buku berhasil diupdate!');
    }

    /**
     * Menghapus buku
     */
    public function destroy($id)
    {
        $book = Book::find($id);
        $book->delete();

        return redirect('/books')->with('success', 'Buku berhasil dihapus!');
    }
}
