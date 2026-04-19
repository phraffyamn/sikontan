<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpatList;
use Illuminate\Http\Request;

class AdminPpatController extends Controller
{
    public function index(Request $request)
    {
        $query = PpatList::orderBy('nama');

        if ($request->filled('kota')) {
            $query->where('kota', $request->kota);
        }

        $ppatList = $query->paginate(15)->withQueryString();
        return view('admin.ppat.index', compact('ppatList'));
    }

    public function create()
    {
        return view('admin.ppat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:100',
            'jenis' => 'required|in:PPAT,Notaris,Keduanya',
            'no_sk' => 'nullable|string|max:100',
            'kota' => 'required|in:Bogor,Depok',
            'alamat' => 'nullable|string',
            'telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        PpatList::create([
            'nama' => $request->nama,
            'gelar' => $request->gelar,
            'jenis' => $request->jenis,
            'no_sk' => $request->no_sk,
            'kota' => $request->kota,
            'alamat' => $request->alamat,
            'telp' => $request->telp,
            'email' => $request->email,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()->route('admin.ppat.index')->with('success', 'Data PPAT/Notaris berhasil ditambahkan!');
    }

    public function edit(PpatList $ppat)
    {
        return view('admin.ppat.edit', compact('ppat'));
    }

    public function update(Request $request, PpatList $ppat)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:100',
            'jenis' => 'required|in:PPAT,Notaris,Keduanya',
            'no_sk' => 'nullable|string|max:100',
            'kota' => 'required|in:Bogor,Depok',
            'alamat' => 'nullable|string',
            'telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $ppat->update([
            'nama' => $request->nama,
            'gelar' => $request->gelar,
            'jenis' => $request->jenis,
            'no_sk' => $request->no_sk,
            'kota' => $request->kota,
            'alamat' => $request->alamat,
            'telp' => $request->telp,
            'email' => $request->email,
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.ppat.index')->with('success', 'Data PPAT/Notaris berhasil diperbarui!');
    }

    public function destroy(PpatList $ppat)
    {
        $ppat->delete();
        return redirect()->route('admin.ppat.index')->with('success', 'Data PPAT/Notaris berhasil dihapus!');
    }
}
