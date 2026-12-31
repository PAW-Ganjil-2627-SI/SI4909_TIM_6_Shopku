<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // MENAMPILKAN DASHBOARD ADMIN
    public function dashboard()
    {
        $products = Product::latest()->get();

        $totalProducts = Product::count();

        $availableStock = Product::where('stock', '>', 0)
            ->sum('stock');

        $outOfStock = Product::where('stock', 0)
            ->count();

        return view('admin.dashboard', compact(
            'products',
            'totalProducts',
            'availableStock',
            'outOfStock'
        ));
    }

    // MENAMPILKAN FORM TAMBAH PRODUK
    public function create()
    {
        $gudangs = Gudang::all();

        return view('admin.create', compact('gudangs'));
    }

    // MENYIMPAN PRODUK BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'product_condition' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'size' => ['nullable', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'id_gudang' => ['required', 'exists:gudang,id_gudang'],

            'target_audience' => ['required', 'array', 'min:1'],
            'target_audience.*' => [
                'required',
                'in:Wanita,Pria,Anak,Unisex'
            ],

            'category' => ['required', 'string', 'max:255'],
            'subcategory' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $validated['image'] = $request->file('image')
            ->store('products', 'public');

        Product::create($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // MENAMPILKAN FORM EDIT PRODUK
    public function edit(Product $product)
    {
        $gudangs = Gudang::all();

        return view('admin.create', compact('product', 'gudangs'));
    }

    // MEMPERBARUI PRODUK
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'product_condition' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'size' => ['nullable', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'id_gudang' => ['required', 'exists:gudang,id_gudang'],

            'target_audience' => ['required', 'array', 'min:1'],
            'target_audience.*' => [
                'required',
                'in:Wanita,Pria,Anak,Unisex'
            ],

            'category' => ['required', 'string', 'max:255'],
            'subcategory' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        // JIKA ADMIN MENGUNGGAH GAMBAR BARU
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // MENGHAPUS PRODUK
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Produk berhasil dihapus!');
    }

    // MENAMPILKAN HALAMAN UTAMA DAN FILTER PRODUK
    public function index(Request $request)
    {
        $query = Product::query();

        // FILTER MULTIPLE TARGET AUDIENS
        $allowedAudiences = [
            'Wanita',
            'Pria',
            'Anak',
            'Unisex'
        ];

        $audiences = array_values(array_intersect(
            (array) $request->input('audience', []),
            $allowedAudiences
        ));

        if (!empty($audiences)) {
            $query->where(function ($audienceQuery) use ($audiences) {
                foreach ($audiences as $audience) {
                    $audienceQuery->orWhereJsonContains(
                        'target_audience',
                        $audience
                    );
                }
            });
        }

        // FILTER KATEGORI
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // FILTER SUBKATEGORI
        if ($request->filled('subcategory')) {
            $query->where('subcategory', $request->subcategory);
        }

        // FILTER BRAND
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        $products = $query->latest()->get();

        return view('index', compact('products'));
    }

    // MENAMPILKAN DETAIL PRODUK
    public function show(int $id)
    {
        $product = Product::active()
            ->with('gudang')
            ->findOrFail($id);

        return view('products.show', compact('product'));
    }
}
