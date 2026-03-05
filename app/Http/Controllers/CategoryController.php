<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Menampilkan semua kategori
     */
    public function index()
    {
        // 🔥 TAMBAHAN: withCount untuk melihat jumlah buku per kategori
        $categories = Category::withCount('books')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Menampilkan form tambah kategori
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'description' => 'nullable|max:500'
        ]);

        Category::create($request->all());

        // 🔥 TAMBAHAN: Flash message dengan session
        return redirect()->route('categories.index')
                         ->with('success', 'Kategori "' . $request->name . '" berhasil ditambahkan!');
    }

    /**
     * 🔥 CONTOH PEMANFAATAN RELASI ONE TO MANY!
     * Menampilkan detail kategori beserta semua buku di dalamnya
     */
    public function show($id)
    {
        // Ambil data category beserta relasi books-nya
        $category = Category::with('books')->find($id);

        // 🔥 TAMBAHAN: Kalau data tidak ditemukan
        if (!$category) {
            return redirect()->route('categories.index')
                             ->with('error', 'Kategori tidak ditemukan!');
        }

        return view('categories.show', compact('category'));
    }

    /**
     * Menampilkan form edit kategori
     */
    public function edit($id)
    {
        $category = Category::find($id);

        // 🔥 TAMBAHAN: Kalau data tidak ditemukan
        if (!$category) {
            return redirect()->route('categories.index')
                             ->with('error', 'Kategori tidak ditemukan!');
        }

        return view('categories.edit', compact('category'));
    }

    /**
     * Mengupdate kategori
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'description' => 'nullable|max:500'
        ]);

        $category = Category::find($id);

        // 🔥 TAMBAHAN: Kalau data tidak ditemukan
        if (!$category) {
            return redirect()->route('categories.index')
                             ->with('error', 'Kategori tidak ditemukan!');
        }

        $category->update($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori "' . $category->name . '" berhasil diupdate!');
    }

    /**
     * Menghapus kategori
     */
    public function destroy($id)
    {
        $category = Category::find($id);

        // 🔥 TAMBAHAN: Kalau data tidak ditemukan
        if (!$category) {
            return redirect()->route('categories.index')
                             ->with('error', 'Kategori tidak ditemukan!');
        }

        $nama = $category->name;
        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori "' . $nama . '" berhasil dihapus!');
    }

    /**
     * 🔥 METHOD TAMBAHAN: Menampilkan buku per kategori
     */
    public function books($id)
    {
        $category = Category::with('books')->find($id);

        if (!$category) {
            return redirect()->route('categories.index')
                             ->with('error', 'Kategori tidak ditemukan!');
        }

        return view('categories.books', compact('category'));
    }
}
