<?php

namespace App\Http\Controllers;

use App\Models\Skincare;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminSkincareController extends Controller
{
    public function index()
{
    $skincares = Skincare::orderBy('id', 'asc')->get();
    return view('admin.skincares.index', compact('skincares'));
}

    public function create()
    {
        return view('admin.skincares.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'nama_produk' => 'required|string|max:255',
        'kategori'    => 'required|string|max:255',
        'harga'       => 'required|numeric',
        'deskripsi'   => 'required|string',
        'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
    ]);

    // Otomatis isi merek jika kosong agar database tidak error

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('skincares', 'public');
    }

    Skincare::create($data);

    return redirect()->route('admin.skincares.index')->with('success', 'Produk berhasil ditambahkan');
}

    public function edit(Skincare $skincare)
    {
        return view('admin.skincares.edit', compact('skincare'));
    }

    public function update(Request $request, Skincare $skincare)
{
    $data = $request->validate([
        'nama_produk' => 'required|string|max:255',
        'kategori'    => 'required|string|max:255',
        'harga'       => 'required|numeric',
        'deskripsi'   => 'required|string',
        'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
    ]);

    if ($request->hasFile('gambar')) {
        if ($skincare->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($skincare->gambar)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($skincare->gambar);
        }
        $data['gambar'] = $request->file('gambar')->store('skincares', 'public');
    } else {
        // Pertahankan gambar lama jika tidak ada file baru yang diupload
        $data['gambar'] = $skincare->gambar;
    }

    $skincare->update($data);

    return redirect()->route('admin.skincares.index')->with('success', 'Produk berhasil diperbarui');
}

    public function destroy(Skincare $skincare)
    {
        if ($skincare->gambar && Storage::disk('public')->exists($skincare->gambar)) {
            Storage::disk('public')->delete($skincare->gambar);
        }
        $skincare->delete();
        return redirect()->route('admin.skincares.index')->with('success', 'Produk berhasil dihapus');
    }

    public function exportPdf()
    {
        $skincares = Skincare::all();
        $pdf = Pdf::loadView('admin.skincares.pdf', compact('skincares'))->setPaper('a4', 'portrait');
        return $pdf->stream('laporan-produk-glowskin.pdf');
    }
}