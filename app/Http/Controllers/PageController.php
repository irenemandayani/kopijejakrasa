<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Client;
use App\Models\Gallery;

class PageController extends Controller
{
    public function home() {
        return view('pages.home');
    }

    public function profil() {
    return view('pages.profil');
    }

    public function about() {
        return view('pages.about');
    }

    public function visiMisi() {
        return view('pages.visi');
    }

    public function produk() {
        return view('pages.produk');
    }

    public function galeri() {
        $galeri = Gallery::all();
        return view('pages.galeri', compact('galeri'));
    }

    public function artikel($kategori) {
        $artikel = Article::where('category', $kategori)->get();
        return view('pages.artikel', compact('artikel', 'kategori'));
    }

    public function event() {
        return view('pages.event');
    }

    public function klien() {
        $klien = Client::all();
        return view('pages.klien', compact('klien'));
    }

    public function kontak() {
        return view('pages.kontak');
    }
}
