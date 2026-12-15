<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:100'],
            'stock_status' => ['nullable', 'in:all,available,low,empty,normal'],
        ]);
        $query = Barang::query();

        if (filled($filters['search'] ?? null)) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if (filled($filters['category'] ?? null)) {
            $query->where('kategori', $filters['category']);
        }

        match ($filters['stock_status'] ?? 'all') {
            'available' => $query->where('stok', '>', 0),
            'low' => $query->whereColumn('stok', '<=', 'stok_minimum'),
            'empty' => $query->where('stok', 0),
            'normal' => $query->whereColumn('stok', '>', 'stok_minimum'),
            default => null,
        };

        $barangs = $query->latest()->paginate(10)->withQueryString();
        $totalProducts = Barang::query()->count();
        $totalStock = Barang::query()->sum('stok');
        $minimumStockCount = Barang::query()->whereColumn('stok', '<=', 'stok_minimum')->count();

        return view('pages.barang.index', [
            'barangs' => $barangs,
            'totalProducts' => $totalProducts,
            'totalStock' => $totalStock,
            'minimumStockCount' => $minimumStockCount,
            'categories' => Barang::query()->whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->orderBy('kategori')->pluck('kategori'),
            'productIndexRoute' => $this->productIndexRouteName(),
            'canManageProducts' => $request->session()->get('employee_role') === 'owner',
        ]);
    }

    public function create(): View
    {
        return view('pages.barang.create', ['productIndexRoute' => $this->productIndexRouteName()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:50|unique:barangs,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'kategori' => 'nullable|string|max:100',
            'satuan' => 'required|string|max:30',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Barang::create($validated);

        return redirect()->route($this->productIndexRouteName())->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang): View
    {
        return view('pages.barang.edit', [
            'barang' => $barang,
            'productIndexRoute' => $this->productIndexRouteName(),
        ]);
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:50|unique:barangs,kode_barang,'.$barang->id,
            'nama_barang' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'kategori' => 'nullable|string|max:100',
            'satuan' => 'required|string|max:30',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $previousImage = $barang->gambar;
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
            $barang->update($validated);

            if ($previousImage) {
                Storage::disk('public')->delete($previousImage);
            }
        } else {
            unset($validated['gambar']);
            $barang->update($validated);
        }

        return redirect()->route($this->productIndexRouteName())->with('success', 'Data barang berhasil diperbarui.');
    }

    // Input stok masuk / penyesuaian stok langsung
    public function updateStok(Request $request, Barang $barang): RedirectResponse
    {
        $request->validate([
            'tipe' => 'required|in:tambah,set',
            'jumlah' => 'required|integer|min:0',
        ]);

        if ($request->tipe === 'tambah') {
            $barang->increment('stok', $request->jumlah);
            $pesan = "Stok {$barang->nama_barang} berhasil ditambah sebanyak {$request->jumlah} {$barang->satuan}.";
        } else {
            $barang->update(['stok' => $request->jumlah]);
            $pesan = "Stok {$barang->nama_barang} berhasil diatur menjadi {$request->jumlah} {$barang->satuan}.";
        }

        return redirect()->route($this->productIndexRouteName())->with('success', $pesan);
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->transaksiDetails()->exists()) {
            return back()->with('error', 'Barang tidak bisa dihapus karena sudah memiliki riwayat transaksi.');
        }

        $gambar = $barang->gambar;
        $barang->delete();

        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return redirect()->route($this->productIndexRouteName())->with('success', 'Data barang berhasil dihapus.');
    }

    private function productIndexRouteName(): string
    {
        return session('employee_role') === 'owner' ? 'owner.barang.index' : 'employee.barang.index';
    }
}
