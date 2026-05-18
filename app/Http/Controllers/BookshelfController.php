<?php

namespace App\Http\Controllers;

use App\Models\Bookshelf;
use Illuminate\Http\Request;

class BookshelfController extends Controller
{
    public function index()
    {
        $bookshelves = Bookshelf::withCount('books')->latest()->paginate(10);
        return view('bookshelves.index', compact('bookshelves'));
    }

    public function create()
    {
        return view('bookshelves.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:bookshelves,code',
            'name' => 'required|string|max:255',
        ]);

        Bookshelf::create($request->all());

        return redirect()->route('bookshelves.index')
                         ->with('success', 'Rak buku berhasil ditambahkan!');
    }

    public function edit(Bookshelf $bookshelf)
    {
        return view('bookshelves.edit', compact('bookshelf'));
    }

    public function update(Request $request, Bookshelf $bookshelf)
    {
        $request->validate([
            'code' => 'required|unique:bookshelves,code,' . $bookshelf->id,
            'name' => 'required|string|max:255',
        ]);

        $bookshelf->update($request->all());

        return redirect()->route('bookshelves.index')
                         ->with('success', 'Rak buku berhasil diperbarui!');
    }

    public function destroy(Bookshelf $bookshelf)
    {
        if ($bookshelf->books()->count() > 0) {
            return redirect()->route('bookshelves.index')
                             ->with('error', 'Tidak bisa dihapus! Masih ada buku di rak ini.');
        }

        $bookshelf->delete();

        return redirect()->route('bookshelves.index')
                         ->with('success', 'Rak buku berhasil dihapus!');
    }
}