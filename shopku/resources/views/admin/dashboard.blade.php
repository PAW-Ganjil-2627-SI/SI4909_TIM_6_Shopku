@extends('layouts.app')

@section('title', 'Admin Dashboard - ShopKu')

@section('content')

<div class="admin-dashboard">

    {{-- HERO ADMIN --}}
    <section class="admin-hero">
        <div class="admin-hero-content">
            <span class="admin-label">SHOPKU ADMIN PANEL</span>

            <h1>
                Welcome, {{ auth()->user()->name }}!
            </h1>

            <p>
                Selamat datang kembali. Kelola katalog produk ShopKu
                dengan mudah melalui dashboard ini.
            </p>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-logout">
                    Logout
                </button>
            </form>
        </div>
    </section>

    {{-- STATISTIK PRODUK --}}
    <section class="admin-statistics">

        <div class="stat-card">
            <span class="stat-title">Total Produk</span>
            <h2>{{ $totalProducts }}</h2>
            <p>Produk terdaftar</p>
        </div>

        <div class="stat-card">
            <span class="stat-title">Total Stok</span>
            <h2>{{ $availableStock }}</h2>
            <p>Barang tersedia</p>
        </div>

        <div class="stat-card">
            <span class="stat-title">Produk Habis</span>
            <h2>{{ $outOfStock }}</h2>
            <p>Produk dengan stok 0</p>
        </div>

    </section>

    {{-- PRODUCT MANAGEMENT --}}
    <section class="admin-products">

        <div class="admin-products-header">
            <div>
                <h2>Product Management</h2>
                <p>Kelola seluruh katalog produk ShopKu.</p>
            </div>

            {{-- TOMBOL AKSI ADMIN --}}
            <div class="admin-management-actions">

                <a href="{{ route('voucher.admin') }}"
                   class="add-product-button">
                    Kelola Voucher
                </a>

                <a href="{{ route('admin.products.create') }}"
                   class="add-product-button">
                    + Tambah Produk
                </a>

            </div>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="admin-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- PRODUCT TABLE --}}
        <div class="product-table-wrapper">

            <table class="admin-product-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kondisi</th>
                        <th>Harga</th>
                        <th>Ukuran</th>
                        <th>Stok</th>
                        <th>Likes</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if ($product->image)
                                    <img
                                        src="{{ $product->imageUrl() }}"
                                        alt="{{ $product->name }}"
                                        class="admin-product-image"
                                    >
                                @else
                                    <span class="no-image">No Image</span>
                                @endif
                            </td>

                            <td>{{ $product->name }}</td>

                            <td>{{ $product->product_condition }}</td>

                            <td>
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $product->size ?? '-' }}</td>

                            <td>
                                @if ($product->stock > 0)
                                    <span class="stock-available">
                                        {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="stock-empty">
                                        Habis
                                    </span>
                                @endif
                            </td>

                            <td>{{ $product->likes }}</td>

                            <td>
                                <div class="product-actions">

                                    <a
                                        href="{{ route('admin.products.edit', $product->id) }}"
                                        class="edit-product-button"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="delete-product-button"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-products">
                                Belum ada produk.
                                Klik tombol Tambah Produk untuk mulai
                                menambahkan katalog ShopKu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

<style>
    .admin-management-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 640px) {
        .admin-management-actions {
            width: 100%;
        }
    }
</style>

@endsection