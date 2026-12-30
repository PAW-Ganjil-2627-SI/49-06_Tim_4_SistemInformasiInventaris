<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use Illuminate\Http\Request;

class RakController extends Controller
{
    // Menampilkan daftar data rak
    public function index(Request $request)
    {
        $rak = DB:: table ('rak')->get();
        $query = DB::table('rak.index')->orderByDesc('id');
        if ($request->filled('rak_id')){
            $query->where('rak_id',
            $request->query('rak_id'));
        }
        $rak = $query->get();
        return view('rak.index', compact('rak'));
    }

    // Menampilkan form tambah rak baru
    public function create()
    {
       return view('rak.create');
    }

    // Menyimpan data rak baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'kode_rak' => 'required',
            'zona'     => 'required',
            'status'   => 'required',
        ]);

        Rak::create([
            'kode_rak' => $request->kode_rak,
            'zona'     => $request->zona,
            'status'   => $request->status,
        ]);

        return redirect()->route('rak.index')->with('success', 'Data rak berhasil ditambahkan.');
    }

    // Menampilkan form edit rak
    public function edit($id)
    {
        $rak = Rak::findOrFail($id);
        return view('rak.edit', compact('rak'));
    }

    // Mengupdate data rak ke database
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_rak' => 'required',
            'zona'     => 'required',
            'status'   => 'required',
        ]);

        $rak = Rak::findOrFail($id);
        $rak->update([
            'kode_rak' => $request->kode_rak,
            'zona'     => $request->zona,
            'status'   => $request->status,
        ]);

        return redirect()->route('rak.index')->with('success', 'Data rak berhasil diupdate.');
    }

    // Menghapus data rak dari database
    public function destroy($id)
    {
        $rak = Rak::findOrFail($id);
        $rak->delete();

        return redirect()->route('rak.index')->with('success', 'Data rak berhasil dihapus.');
    }
}