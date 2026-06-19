<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PertanyaanKuesioner;
use App\Models\Prodi;

class KuesionerController extends Controller
{
    public function index()
    {
        $pertanyaan = PertanyaanKuesioner::with('prodi')->paginate(20);
        return view('admin.kuesioner.index', compact('pertanyaan'));
    }

    public function create()
    {
        $prodis = Prodi::all();
        return view('admin.kuesioner.create', compact('prodis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'prodi_id' => 'required|exists:prodi,id',
            'pertanyaan' => 'required|string',
        ]);
        PertanyaanKuesioner::create($data);
        return redirect()->route('admin.kuesioner.index')->with('success','Pertanyaan dibuat');
    }

    public function edit(PertanyaanKuesioner $kuesioner)
    {
        $prodis = Prodi::all();
        return view('admin.kuesioner.edit', compact('kuesioner','prodis'));
    }

    public function update(Request $request, PertanyaanKuesioner $kuesioner)
    {
        $data = $request->validate([
            'prodi_id' => 'required|exists:prodi,id',
            'pertanyaan' => 'required|string',
        ]);
        $kuesioner->update($data);
        return redirect()->route('admin.kuesioner.index')->with('success','Pertanyaan diperbarui');
    }

    public function destroy(PertanyaanKuesioner $kuesioner)
    {
        $kuesioner->delete();
        return back()->with('success','Pertanyaan dihapus');
    }
}
