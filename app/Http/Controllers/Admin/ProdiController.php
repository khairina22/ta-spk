<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prodi;

class ProdiController extends Controller
{
    public function index()
    {
        $prodis = Prodi::paginate(20);
        return view('admin.prodi.index', compact('prodis'));
    }

    public function create()
    {
        $mapels = \App\Models\Mapel::all();
        return view('admin.prodi.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_prodi' => 'required|string',
            'mapel_id' => 'required|array|min:1',
            'mapel_id.*' => 'exists:mapel,id',
        ], [
            'mapel_id.required' => 'Pilih minimal satu mapel pendukung.',
            'mapel_id.array' => 'Pilih minimal satu mapel pendukung.',
            'mapel_id.min' => 'Pilih minimal satu mapel pendukung.',
            'mapel_id.*.exists' => 'Mapel pendukung tidak valid.',
        ]);
        $prodi = Prodi::create(['nama_prodi'=>$data['nama_prodi']]);
        $mapelIds = $request->input('mapel_id', []);
        $prodi->mapel()->sync($mapelIds);
        return redirect()->route('admin.prodi.index')->with('success','Prodi dibuat');
    }

    public function edit(Prodi $prodi)
    {
        $mapels = \App\Models\Mapel::all();
        $prodi->load('mapel');
        return view('admin.prodi.edit', compact('prodi','mapels'));
    }

    public function update(Request $request, Prodi $prodi)
    {
        $data = $request->validate([
            'nama_prodi' => 'required|string',
            'mapel_id' => 'required|array|min:1',
            'mapel_id.*' => 'exists:mapel,id',
        ], [
            'mapel_id.required' => 'Pilih minimal satu mapel pendukung.',
            'mapel_id.array' => 'Pilih minimal satu mapel pendukung.',
            'mapel_id.min' => 'Pilih minimal satu mapel pendukung.',
            'mapel_id.*.exists' => 'Mapel pendukung tidak valid.',
        ]);
        $prodi->update(['nama_prodi'=>$data['nama_prodi']]);
        $mapelIds = $request->input('mapel_id', []);
        $prodi->mapel()->sync($mapelIds);
        return redirect()->route('admin.prodi.index')->with('success','Prodi diperbarui');
    }

    public function destroy(Prodi $prodi)
    {
        $prodi->delete();
        return back()->with('success','Prodi dihapus');
    }
}
