<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    /**
     * Menampilkan semua artikel di halaman publik
     */
    public function index()
    {
        // Ambil semua artikel dari database, terbaru di atas
        $articles = Article::latest()->get();
        return view('pages.artikel', compact('articles'));
    }

    /**
     * Menampilkan artikel berdasarkan kategori
     */
    public function kategori($kategori)
    {
        $articles = Article::where('category', $kategori)->latest()->get();
        return view('pages.artikel', compact('articles'));
    }

    /**
     * Menampilkan detail artikel berdasarkan ID
     */
    public function show($id)
    {
        // Ambil artikel berdasarkan ID atau gagal 404 jika tidak ada
        $article = Article::findOrFail($id);
        return view('pages.artikel-detail', compact('article'));
    }

    /**
     * Menyimpan artikel baru dari admin
     */
    public function store(Request $request)
    {
        // Validasi form
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string',
            'date' => 'nullable|date'
        ]);

        // Simpan ke database
        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'category' => $request->category,
            'date' => $request->date ?? now()
        ]);

        return redirect()->back()->with('success', 'Artikel berhasil diupload!');
    }

    /**
     * Menghapus artikel (khusus admin)
     */
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->back()->with('success', 'Artikel berhasil dihapus!');
    }
}
