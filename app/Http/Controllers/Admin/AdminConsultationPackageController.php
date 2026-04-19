<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationPackage;
use Illuminate\Http\Request;

class AdminConsultationPackageController extends Controller
{
    public function index()
    {
        $packages = ConsultationPackage::orderBy('sort_order')->get();
        return view('admin.konsultasi.packages', compact('packages'));
    }

    public function create()
    {
        return view('admin.konsultasi.package-form', ['package' => new ConsultationPackage()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:100',
            'description'      => 'nullable|string',
            'duration_minutes' => 'required|integer|min:5|max:180',
            'price'            => 'required|integer|min:0',
            'sort_order'       => 'integer|min:0',
            'is_active'        => 'nullable',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        ConsultationPackage::create($data);
        return redirect()->route('admin.consultation-packages.index')->with('success', 'Paket ditambahkan.');
    }

    public function edit(ConsultationPackage $consultationPackage)
    {
        return view('admin.konsultasi.package-form', ['package' => $consultationPackage]);
    }

    public function update(Request $request, ConsultationPackage $consultationPackage)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:100',
            'description'      => 'nullable|string',
            'duration_minutes' => 'required|integer|min:5|max:180',
            'price'            => 'required|integer|min:0',
            'sort_order'       => 'integer|min:0',
            'is_active'        => 'nullable',
        ]);
        $data['is_active'] = $request->boolean('is_active', false);
        $consultationPackage->update($data);
        return redirect()->route('admin.consultation-packages.index')->with('success', 'Paket diperbarui.');
    }

    public function destroy(ConsultationPackage $consultationPackage)
    {
        $consultationPackage->delete();
        return back()->with('success', 'Paket dihapus.');
    }
}
