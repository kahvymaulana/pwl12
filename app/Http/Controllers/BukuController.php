<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Bookshelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $data['books'] = Book::with('bookshelf')->latest()->paginate(10); // tambah pagination
        return view('books.index', $data);
    }

    public function create()
    {
        $bookshelves = Bookshelf::orderBy('name')->get();
        return view('books.create', compact('bookshelves'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|max:255',
            'author'       => 'required|max:150',
            'year'         => 'required|digits:4|integer|min:1900|max:'.date('Y'),
            'publisher'    => 'required|max:100',
            'city'         => 'required|max:75',
            'bookshelf_id' => 'required|exists:bookshelves,id',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if($request->hasFile('cover')){
            $path = $request->file('cover')->storeAs(
                'cover_buku',
                'cover_buku_'.time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        Book::create($validated);

        $notification = [
            'message' => 'Data buku berhasil ditambahkan!',
            'alert-type' => 'success'
        ];

        return redirect()->route('books')->with($notification);
    }

    public function edit(Book $book)
    {
        $bookshelves = Bookshelf::orderBy('name')->get();
        return view('books.edit', compact('book', 'bookshelves'));
    }

    public function update(Request $request, Book $book)
    {

        $validated = $request->validate([
            'title'        => 'required|max:255',
            'author'       => 'required|max:150',
            'year'         => 'required|digits:4|integer|min:1900|max:'.date('Y'),
            'publisher'    => 'required|max:100',
            'city'         => 'required|max:75',
            'bookshelf_id' => 'required|exists:bookshelves,id',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if($request->hasFile('cover')){
            if($book->cover){
                Storage::disk('public')->delete('cover_buku/'.$book->cover);
            }
            $path = $request->file('cover')->storeAs(
                'cover_buku',
                'cover_buku_'.time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        $book->update($validated);

        $notification = [
            'message' => 'Data buku berhasil diperbarui!',
            'alert-type' => 'success'
        ];

        return redirect()->route('books')->with($notification);
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete('cover_buku/'.$book->cover);
        }

        $book->delete();

        $notification = [
            'message' => 'Data buku berhasil dihapus!',
            'alert-type' => 'success'
        ];

        return redirect()->route('books')->with($notification);
    }
}