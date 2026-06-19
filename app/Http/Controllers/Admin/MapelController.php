<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mapel;

class MapelController extends Controller
{
    public function index()
    {
        $mapels = Mapel::paginate(20);
        return view('admin.mapel.index', compact('mapels'));
    }

    public function create()
    {
        return view('admin.mapel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama_mapel' => 'required|string']);
        Mapel::create($data);
        return redirect()->route('admin.mapel.index')->with('success','Mapel dibuat');
    }

    public function edit(Mapel $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        $data = $request->validate(['nama_mapel' => 'required|string']);
        $mapel->update($data);
        return redirect()->route('admin.mapel.index')->with('success','Mapel diperbarui');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return back()->with('success','Mapel dihapus');
    }
}
