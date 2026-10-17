<?php

namespace App\Http\Controllers;

use App\Models\Skincare;
use Illuminate\Http\Request;

class SkincareController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function products()
    {
        $skincares = Skincare::all();
        return view('skincares.index', compact('skincares'));
    }

    // Method untuk menampilkan detail produk berdasarkan ID
    public function show($id)
    {
        $skincare = Skincare::findOrFail($id);
        return view('skincares.show', compact('skincare'));
    }

    public function contact()
    {
        return view('contact');
    }
}