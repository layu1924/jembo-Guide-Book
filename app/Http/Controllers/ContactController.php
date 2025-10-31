<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string',
            'no_telepon' => 'required|string|max:20'
        ]);

        return redirect()->back()->with('success', 'Pesan Anda telah terkirim!');
    }
}