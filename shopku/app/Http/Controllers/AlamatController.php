<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class AlamatController extends Controller
{
    // READ: tampilkan semua alamat
    public function index()
    {
        $daftar_alamat = Alamat::orderByDesc('id')->get();
    $pelanggan = Pelanggan::find(1);
    return view('alamat.index', compact('daftar_alamat', 'pelanggan'));
    }

    // CREATE: simpan alamat baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'label'          => 'required|string|max:100',
            'penerima'       => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'kota'           => 'required|string|max:100',
            'kodepos'        => 'required|string|max:10',
        ]);

        Alamat::create($data);

        return redirect()->route('alamat.index')
            ->with('success', 'Alamat berhasil ditambahkan!');
    }

    // UPDATE (bagian 1): tampilkan form edit
    public function edit(Alamat $alamat)
    {
        return view('alamat.edit', compact('alamat'));
    }

    // UPDATE (bagian 2): simpan perubahan
    public function update(Request $request, Alamat $alamat)
    {
        $data = $request->validate([
            'label'          => 'required|string|max:100',
            'penerima'       => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'kota'           => 'required|string|max:100',
            'kodepos'        => 'required|string|max:10',
        ]);

        $alamat->update($data);

        return redirect()->route('alamat.index')
            ->with('success', 'Alamat berhasil diperbarui!');
    }

    // DELETE: hapus alamat
    public function destroy(Alamat $alamat)
    {
        $alamat->delete();

        return redirect()->route('alamat.index')
            ->with('success', 'Alamat berhasil dihapus!');
    }
}