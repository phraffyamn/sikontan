<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeBase;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    public function index()
    {
        $items = KnowledgeBase::orderBy('sort_order')->orderBy('category')->get();
        return view('admin.knowledge-base.index', compact('items'));
    }

    public function create()
    {
        return view('admin.knowledge-base.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'category'   => 'required|in:regulasi,prosedur,biaya,template',
            'content'    => 'required|string',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'boolean',
        ]);

        $data['is_active']  = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        KnowledgeBase::create($data);
        return redirect()->route('admin.knowledge-base.index')->with('success', 'Knowledge base berhasil ditambahkan.');
    }

    public function edit(KnowledgeBase $knowledgeBase)
    {
        return view('admin.knowledge-base.edit', compact('knowledgeBase'));
    }

    public function update(Request $request, KnowledgeBase $knowledgeBase)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'category'   => 'required|in:regulasi,prosedur,biaya,template',
            'content'    => 'required|string',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'boolean',
        ]);

        $data['is_active']  = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $knowledgeBase->update($data);
        return redirect()->route('admin.knowledge-base.index')->with('success', 'Knowledge base berhasil diperbarui.');
    }

    public function destroy(KnowledgeBase $knowledgeBase)
    {
        $knowledgeBase->delete();
        return back()->with('success', 'Entry berhasil dihapus.');
    }

    public function show(KnowledgeBase $knowledgeBase)
    {
        return redirect()->route('admin.knowledge-base.edit', $knowledgeBase);
    }
}
