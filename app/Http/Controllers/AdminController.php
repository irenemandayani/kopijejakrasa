<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\Client;

class AdminController extends Controller
{
    public function dashboard() {
        return view('dashboard.index');
    }

    public function uploadArtikel(Request $request) {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'category' => 'required',
            'file' => 'nullable|file',
        ]);

        $path = $request->file('file')?->store('uploads', 'public');

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'category' => $request->category,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Artikel berhasil diunggah');
    }

    public function uploadGaleri(Request $request) {
        $request->validate([
            'image' => 'required|image',
            'caption' => 'nullable',
        ]);

        $path = $request->file('image')->store('galeri', 'public');

        Gallery::create([
            'image' => $path,
            'caption' => $request->caption,
        ]);

        return back()->with('success', 'Galeri berhasil diunggah');
    }

    public function uploadKlien(Request $request) {
        $request->validate([
            'name' => 'required',
            'logo' => 'required|image',
        ]);

        $path = $request->file('logo')->store('klien', 'public');

        Client::create([
            'name' => $request->name,
            'logo' => $path,
        ]);

        return back()->with('success', 'Klien berhasil ditambahkan');
    }
}
