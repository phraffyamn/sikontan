<?php

namespace App\Http\Controllers;

use App\Models\PpatList;
use Illuminate\Http\Request;

class PpatController extends Controller
{
    public function index(Request $request)
    {
        $query = PpatList::where('aktif', true)->orderBy('nama');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kota')) {
            $query->where('kota', $request->kota);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $ppatList = $query->paginate(12)->withQueryString();

        return view('ppat.index', compact('ppatList'));
    }
}
