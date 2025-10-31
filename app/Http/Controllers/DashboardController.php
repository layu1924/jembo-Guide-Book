<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil 6 buku terbaru untuk ditampilkan di dashboard
        $books = Book::latest()->take(6)->get();
        
        return view('dashboard', compact('books'));
    }
}