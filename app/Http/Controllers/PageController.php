<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\WasteBank;
use App\Models\WasteCategory;

class PageController extends Controller
{
    public function kalkulator()
    {
        $categories = WasteCategory::all();
        return view('kalkulator', compact('categories'));
    }

    public function peta()
    {
        $banks = WasteBank::all();
        return view('peta', compact('banks'));
    }

    public function berita()
    {
        $articles = Article::with('user')->where('status', 'published')->latest()->get();
        return view('berita', compact('articles'));
    }

    public function beritaShow(string $slug)
    {
        $article = Article::with('user')->where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('berita-detail', compact('article'));
    }
}
