<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $barangs = Barang::with('kategori')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('kode_barang', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_barang')
            ->paginate(10)
            ->withQueryString();

        return view('barang.index', compact('barangs', 'search'));
    }

    public function create()
    {
        $kategoris = Kategori::all();

        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'kode_barang' => 'required|string|max:20|unique:barang,kode_barang',
            'nama_barang' => 'required|string|max:100',
            'tahun_pengadaan' => 'required|integer|digits:4|min:2000|max:2026',
            'jumlah' => 'required|integer|min:0|max:9999',
            'lokasi' => 'nullable|string',
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',

            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.string' => 'Kode barang harus berupa teks.',
            'kode_barang.max' => 'Kode barang maksimal 20 karakter.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar.',

            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.string' => 'Nama barang harus berupa teks.',
            'nama_barang.max' => 'Nama barang maksimal 100 karakter.',

            'tahun_pengadaan.required' => 'Tahun pengadaan wajib diisi.',
            'tahun_pengadaan.integer' => 'Tahun pengadaan harus berupa angka.',
            'tahun_pengadaan.digits' => 'Tahun pengadaan harus terdiri dari 4 digit.',
            'tahun_pengadaan.min' => 'Tahun pengadaan minimal 2000.',
            'tahun_pengadaan.max' => 'Tahun pengadaan maksimal 2026.',

            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah tidak boleh kurang dari 0.',
            'jumlah.max' => 'Jumlah maksimal 9999.',

            'lokasi.string' => 'Lokasi harus berupa teks.',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $barang->load('kategori');

        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        $judul = 'Ubah Barang';

        return view('barang.edit', compact('barang', 'kategoris', 'judul'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'kode_barang' => 'required|string|max:20|unique:barang,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:100',
            'tahun_pengadaan' => 'required|integer|digits:4|min:2000|max:2026',
            'jumlah' => 'required|integer|min:0|max:9999',
            'lokasi' => 'nullable|string',
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',

            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.string' => 'Kode barang harus berupa teks.',
            'kode_barang.max' => 'Kode barang maksimal 20 karakter.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar.',

            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.string' => 'Nama barang harus berupa teks.',
            'nama_barang.max' => 'Nama barang maksimal 100 karakter.',

            'tahun_pengadaan.required' => 'Tahun pengadaan wajib diisi.',
            'tahun_pengadaan.integer' => 'Tahun pengadaan harus berupa angka.',
            'tahun_pengadaan.digits' => 'Tahun pengadaan harus terdiri dari 4 digit.',
            'tahun_pengadaan.min' => 'Tahun pengadaan minimal 2000.',
            'tahun_pengadaan.max' => 'Tahun pengadaan maksimal 2026.',

            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah tidak boleh kurang dari 0.',
            'jumlah.max' => 'Jumlah maksimal 9999.',

            'lokasi.string' => 'Lokasi harus berupa teks.',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $namaBarang = $barang->nama_barang;

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', "Barang {$namaBarang} berhasil dihapus.");
    }
}
