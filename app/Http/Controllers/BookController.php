<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    /**
     * Wajibkan autentikasi untuk semua method, kecuali index dan show.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:access-admin-features')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::query();

        // Filter berdasarkan search (judul)
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan tanggal dari
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter berdasarkan tanggal sampai
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Pagination dengan menjaga query string (filter tetap aktif saat ganti halaman)
        $books = $query->latest()->paginate(9)->appends($request->all());
        
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'pdf_file' => 'required|file|mimes:pdf|max:20480',
        ]);

        $path = $request->file('pdf_file')->store('pdfs', 'public');

        Book::create([
            'title' => $request->title,
            'pdf_path' => $path,
        ]);

        return redirect()->route('books.index')->with('success', 'Buku baru berhasil diupload.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $path = $book->pdf_path;

        if ($request->hasFile('pdf_file')) {
            Storage::disk('public')->delete($book->pdf_path);
            $path = $request->file('pdf_file')->store('pdfs', 'public');
        }

        $book->update([
            'title' => $request->title,
            'pdf_path' => $path,
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        Storage::disk('public')->delete($book->pdf_path);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}