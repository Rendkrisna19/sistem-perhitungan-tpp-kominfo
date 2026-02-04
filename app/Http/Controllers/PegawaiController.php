<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        
        $pegawais = Pegawai::when($cari, function ($query, $cari) {
                return $query->where('nama', 'like', "%{$cari}%")
                             ->orWhere('nip', 'like', "%{$cari}%");
            })
            ->orderBy('kelas_jabatan', 'desc')
            ->paginate(10);

        return view('pegawai.index', compact('pegawais'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:pegawais,nip',
            'nama' => 'required',
            'jabatan' => 'required',
            'kelas_jabatan' => 'required|numeric',
            'tpp_basic' => 'required|numeric',
        ]);

        Pegawai::create($request->all());
        return back()->with('success', 'Pegawai berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $request->validate([
            'nip' => 'required|unique:pegawais,nip,'.$id,
            'nama' => 'required',
            'jabatan' => 'required',
            'tpp_basic' => 'required|numeric',
        ]);

        $pegawai->update($request->all());
        return back()->with('success', 'Data Pegawai berhasil diupdate');
    }

    public function destroy($id)
    {
        Pegawai::findOrFail($id)->delete();
        return back()->with('success', 'Pegawai berhasil dihapus');
    }
}