<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AlamatController extends Controller
{
    // READ: tampilkan semua alamat dan profil pelanggan
    public function index()
    {
        $daftar_alamat = Alamat::orderByDesc('id')->get();
        $pelanggan = Pelanggan::find(1);

        return view('alamat.index', compact(
            'daftar_alamat',
            'pelanggan'
        ));
    }

    // SIMPAN PROFIL PELANGGAN
    public function simpanProfil(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'nohp' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
        ]);

        // Mengambil pelanggan dengan ID 1
        $pelanggan = Pelanggan::find(1);

        if (!$pelanggan) {
            $pelanggan = new Pelanggan();
        }

        // Update data profil
        $pelanggan->nama = $data['nama'];
        $pelanggan->email = $data['email'];
        $pelanggan->nohp = $data['nohp'];

        // Password hanya diperbarui jika diisi
        if (!empty($data['password'])) {
            $pelanggan->password = Hash::make($data['password']);
        }

        $pelanggan->save();

        return redirect()
            ->route('alamat.index')
            ->with('success', 'Profil berhasil disimpan!');
    }

    // CREATE: simpan alamat baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'label'          => 'required|string|max:100',
            'penerima'       => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'kota'           => 'required|string|max:100',
            'kodepos'        => 'required|string|max:20',
        ]);

        Alamat::create($data);

        return redirect()->route('alamat.index')
            ->with('success', 'Alamat berhasil ditambahkan!');
    }

    // UPDATE: tampilkan form edit
    public function edit(Alamat $alamat)
    {
        return view('alamat.edit', compact('alamat'));
    }

    // UPDATE: simpan perubahan alamat
    public function update(Request $request, Alamat $alamat)
    {
        $data = $request->validate([
            'label'          => 'required|string|max:100',
            'penerima'       => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'kota'           => 'required|string|max:100',
            'kodepos'        => 'required|string|max:20',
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
