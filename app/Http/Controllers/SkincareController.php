<?php

namespace App\Http\Controllers;

use App\Models\Skincare;
use App\Models\CompanyProfile;
use App\Models\Article;
use Illuminate\Http\Request;

class SkincareController extends Controller
{
   public function home()
{
    $skincares = \App\Models\Skincare::orderBy('id', 'asc')->take(3)->get();
    $articles  = \App\Models\Article::orderBy('id', 'asc')->get();
    $galleries = \App\Models\Gallery::orderBy('id', 'asc')->get();
    $profile   = \App\Models\CompanyProfile::first();

    return view('home', compact('skincares', 'articles', 'galleries', 'profile'));
}

    public function about()
    {
        $profile = CompanyProfile::first();
        return view('about', compact('profile'));
    }

    public function products()
{
    $skincares = Skincare::orderBy('id', 'asc')->get();
    return view('skincares.index', compact('skincares'));
}

    public function show($id)
    {
        $skincare = Skincare::findOrFail($id);
        return view('skincares.show', compact('skincare'));
    }

    public function showArticle($id)
{
    $article = Article::findOrFail($id);
    return view('articles.show', compact('article'));
}

    public function contact()
    {
        $profile = CompanyProfile::first();
        return view('contact', compact('profile'));
    }
}