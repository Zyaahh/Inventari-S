<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $barangs = Barang::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_barang', 'like', "%{$q}%")
                        ->orWhere('nama_barang', 'like', "%{$q}%")
                        ->orWhere('kategori', 'like', "%{$q}%");
                });
            })
            ->orderBy('kode_barang')
            ->paginate(5)
            ->withQueryString();

        return view('admin.data-barang', compact('barangs', 'q'));
    }

    public function create()
    {
        $barang = new Barang();

        return view('admin.tambah-barang', compact('barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang' => ['required', 'string', 'max:30', 'unique:barang,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori'    => ['required', 'string', 'max:100'],
            'stok'        => ['required', 'integer', 'min:0'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'unique'   => ':attribute sudah terdaftar.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => 'Format :attribute harus berupa JPG, JPEG, PNG, atau WEBP.',
            'max'      => 'Ukuran :attribute maksimal 2 MB.',
        ], [
            'kode_barang' => 'Kode barang',
            'nama_barang' => 'Nama barang',
            'kategori'    => 'Kategori',
            'stok'        => 'Stok',
            'gambar'      => 'Gambar barang',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('admin.tambah-barang', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori'    => ['required', 'string', 'max:100'],
            'stok'        => ['required', 'integer', 'min:0'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => 'Format :attribute harus berupa JPG, JPEG, PNG, atau WEBP.',
            'max'      => 'Ukuran :attribute maksimal 2 MB.',
        ], [
            'nama_barang' => 'Nama barang',
            'kategori'    => 'Kategori',
            'stok'        => 'Stok',
            'gambar'      => 'Gambar barang',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($barang);
            $data['gambar'] = $request->file('gambar')->store('barang', 'public');
        } else {
            unset($data['gambar']);
        }

        $barang->update($data);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $this->hapusGambar($barang);
        $namaBarang = $barang->nama_barang;
        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang "' . $namaBarang . '" berhasil dihapus.');
    }

    private function hapusGambar(Barang $barang): void
    {
        if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }
    }
}