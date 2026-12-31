@extends('layouts.app')

@section('title', isset($product) ? 'Edit Produk - ShopKu' : 'Tambah Produk - ShopKu')

@section('content')

@php
    $selectedAudiences = old(
        'target_audience',
        isset($product)
            ? (is_array($product->target_audience)
                ? $product->target_audience
                : [$product->target_audience])
            : []
    );

    $selectedAudiences = (array) $selectedAudiences;
@endphp

<div class="admin-form-container">

    <div class="admin-form-header">
        <div>
            <span class="admin-label">SHOPKU ADMIN PANEL</span>

            <h1>
                {{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }}
            </h1>

            <p>
                {{ isset($product)
                    ? 'Perbarui informasi produk di katalog ShopKu.'
                    : 'Masukkan informasi produk baru ke katalog ShopKu.' }}
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-button">
            Kembali
        </a>
    </div>

    <div class="admin-form-card">

        <form
            action="{{ isset($product)
                ? route('admin.products.update', $product->id)
                : route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            @if(isset($product))
                @method('PUT')
            @endif

            {{-- NAMA PRODUK --}}
            <div class="form-group">
                <label for="name">Nama Produk</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $product->name ?? '') }}"
                    placeholder="Contoh: Nike Air Force 1"
                    required
                >

                @error('name')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- KONDISI --}}
            <div class="form-group">
                <label for="product_condition">Kondisi Produk</label>

                <select id="product_condition" name="product_condition" required>
                    <option value="">Pilih kondisi produk</option>

                    @foreach ([
                        'Baru',
                        'Seperti Baru',
                        'Sangat Baik',
                        'Baik',
                        'Cukup Baik'
                    ] as $condition)
                        <option
                            value="{{ $condition }}"
                            {{ old('product_condition', $product->product_condition ?? '') == $condition ? 'selected' : '' }}
                        >
                            {{ $condition }}
                        </option>
                    @endforeach
                </select>

                @error('product_condition')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- HARGA --}}
            <div class="form-group">
                <label for="price">Harga (Rp)</label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    value="{{ old('price', $product->price ?? '') }}"
                    placeholder="Contoh: 250000"
                    min="0"
                    step="0.01"
                    required
                >

                @error('price')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- UKURAN --}}
            <div class="form-group">
                <label for="size">Ukuran</label>

                <input
                    type="text"
                    id="size"
                    name="size"
                    value="{{ old('size', $product->size ?? '') }}"
                    placeholder="Contoh: M, L, XL, 42"
                >

                @error('size')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- TARGET AUDIENS MULTIPLE --}}
            <div class="form-group">
                <label>Target Audiens</label>

                <div style="display: flex; flex-wrap: wrap; gap: 16px; margin-top: 10px;">

                    @foreach ([
                        'Wanita' => 'Wanita',
                        'Pria' => 'Pria',
                        'Anak' => 'Anak-anak',
                        'Unisex' => 'Unisex'
                    ] as $value => $label)

                        <label
                            for="audience_{{ $value }}"
                            style="display: flex; align-items: center; gap: 7px; cursor: pointer; font-weight: normal;"
                        >
                            <input
                                type="checkbox"
                                id="audience_{{ $value }}"
                                name="target_audience[]"
                                value="{{ $value }}"
                                {{ in_array($value, $selectedAudiences) ? 'checked' : '' }}
                            >

                            {{ $label }}
                        </label>

                    @endforeach

                </div>

                @error('target_audience')
                    <small class="form-error">{{ $message }}</small>
                @enderror

                @error('target_audience.*')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- KATEGORI --}}
            <div class="form-group">
                <label for="category">Kategori</label>

                <select id="category" name="category" required>
                    <option value="">Pilih kategori</option>

                    @foreach (['Fashion', 'Elektronik', 'Rumah', 'Olahraga'] as $category)
                        <option
                            value="{{ $category }}"
                            {{ old('category', $product->category ?? '') == $category ? 'selected' : '' }}
                        >
                            {{ $category }}
                        </option>
                    @endforeach
                </select>

                @error('category')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- SUBKATEGORI --}}
            <div class="form-group">
                <label for="subcategory">Subkategori</label>

                <select id="subcategory" name="subcategory" required>
                    <option value="">Pilih subkategori</option>

                    @foreach ([
                        'Atasan',
                        'Bawahan',
                        'Sepatu',
                        'Tas',
                        'Jaket',
                        'Dress',
                        'Pakaian',
                        'Smartphone',
                        'Laptop',
                        'Aksesori',
                        'Perlengkapan Rumah',
                        'Peralatan Olahraga'
                    ] as $subcategory)
                        <option
                            value="{{ $subcategory }}"
                            {{ old('subcategory', $product->subcategory ?? '') == $subcategory ? 'selected' : '' }}
                        >
                            {{ $subcategory }}
                        </option>
                    @endforeach
                </select>

                @error('subcategory')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- BRAND --}}
            <div class="form-group">
                <label for="brand">Brand</label>

                <input
                    type="text"
                    id="brand"
                    name="brand"
                    value="{{ old('brand', $product->brand ?? '') }}"
                    placeholder="Contoh: Nike, Adidas, Uniqlo"
                >

                @error('brand')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- DESKRIPSI --}}
            <div class="form-group">
                <label for="description">Deskripsi Produk</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Jelaskan detail produk..."
                >{{ old('description', $product->description ?? '') }}</textarea>

                @error('description')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- STOK --}}
            <div class="form-group">
                <label for="stock">Jumlah Stok</label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    value="{{ old('stock', $product->stock ?? 1) }}"
                    min="0"
                    required
                >

                @error('stock')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- GUDANG --}}
            <div class="form-group">
                <label for="id_gudang">Gudang Produk</label>

                <select id="id_gudang" name="id_gudang" required>
                    <option value="">Pilih gudang</option>

                    @foreach ($gudangs as $gudang)
                        <option
                            value="{{ $gudang->id_gudang }}"
                            {{ old('id_gudang', $product->id_gudang ?? '') == $gudang->id_gudang ? 'selected' : '' }}
                        >
                            Gudang #{{ $gudang->id_gudang }}
                        </option>
                    @endforeach
                </select>

                @error('id_gudang')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- GAMBAR --}}
            <div class="form-group">
                <label for="image">Gambar Produk</label>

                @if(isset($product) && $product->image)
                    <div style="margin-bottom: 12px;">
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px;"
                        >

                        <p class="form-hint">Gambar saat ini</p>
                    </div>
                @endif

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                    {{ isset($product) ? '' : 'required' }}
                >

                <small class="form-hint">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.

                    @if(isset($product))
                        Kosongkan jika tidak ingin mengganti gambar.
                    @endif
                </small>

                @error('image')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- BUTTON --}}
            <div class="form-actions">

                <a href="{{ route('admin.dashboard') }}" class="cancel-button">
                    Batal
                </a>

                <button type="submit" class="save-product-button">
                    {{ isset($product) ? 'Simpan Perubahan' : 'Simpan Produk' }}
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
