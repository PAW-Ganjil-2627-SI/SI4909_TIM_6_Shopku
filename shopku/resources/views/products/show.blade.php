@extends('layouts.app')

@section('title', $product->name . ' - ShopKu')

@section('content')

@php
    $audiences = is_array($product->target_audience)
        ? $product->target_audience
        : [];

    $audienceLabels = [
        'Wanita' => 'Wanita',
        'Pria' => 'Pria',
        'Anak' => 'Anak-anak',
        'Unisex' => 'Unisex',
    ];
@endphp

<style>
    .detail-page {
        background: #fff;
        padding: 35px 20px 60px;
        min-height: 70vh;
    }

    .detail-container {
        max-width: 1050px;
        margin: 0 auto;
    }

    .detail-back {
        display: inline-block;
        margin-bottom: 25px;
        color: #555;
        text-decoration: none;
        font-size: 14px;
    }

    .detail-back:hover {
        color: #d49d13;
    }

    /* KOTAK UTAMA PRODUK */

    .detail-product-card {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        padding: 25px;
    }

    /* LAYOUT FOTO DAN INFORMASI */

    .detail-layout {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 35px;
        align-items: start;
    }

    .detail-image-container {
        width: 100%;
        background: #f5f5f5;
        border-radius: 10px;
        overflow: hidden;
    }

    .detail-image {
        width: 100%;
        max-height: 650px;
        display: block;
        object-fit: contain;
    }

    .detail-information {
        padding: 5px 0;
    }

    .detail-category {
        color: #999;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .detail-name {
        color: #222;
        font-size: 27px;
        font-weight: 600;
        margin: 0 0 15px;
    }

    .detail-price {
        font-size: 27px;
        font-weight: 700;
        color: #222;
        margin: 0 0 12px;
    }

    .detail-stock {
        display: inline-block;
        background: #f4f4f4;
        color: #555;
        padding: 7px 12px;
        border-radius: 5px;
        font-size: 12px;
        margin-bottom: 22px;
    }

    .detail-divider {
        border: none;
        border-top: 1px solid #e8e8e8;
        margin: 20px 0;
    }

    .detail-section-title {
        font-size: 16px;
        font-weight: 600;
        color: #222;
        margin: 0 0 15px;
    }

    /* TABEL DETAIL PRODUK */

    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table td {
        padding: 10px 0;
        font-size: 14px;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-table td:first-child {
        width: 40%;
        color: #888;
    }

    .detail-table td:last-child {
        color: #333;
        font-weight: 500;
    }

    /* TARGET AUDIENS */

    .detail-audiences {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .detail-audience-tag {
        border: 1px solid #ddd;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        color: #555;
    }

    /* DESKRIPSI DI DALAM KOTAK UTAMA */

    .detail-description-box {
        border-top: 1px solid #e5e5e5;
        margin-top: 30px;
        padding-top: 25px;
    }

    .detail-description {
        color: #555;
        font-size: 14px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
        margin: 0;
    }

    .detail-description-empty {
        color: #999;
        font-size: 14px;
        margin: 0;
    }

    /* TOMBOL PEMBELIAN DI LUAR KOTAK */

    .detail-purchase-buttons {
        max-width: 500px;
        margin: 25px auto 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    .btn-checkout,
    .btn-add-cart {
        width: 100%;
        padding: 14px 18px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .btn-checkout {
        background: #dda51c;
        color: white;
        border: 1px solid #dda51c;
    }

    .btn-checkout:hover {
        background: #c89312;
        border-color: #c89312;
    }

    .btn-add-cart {
        background: white;
        color: #333;
        border: 1px solid #dda51c;
    }

    .btn-add-cart:hover {
        background: #fff8e8;
    }

    .btn-checkout:disabled,
    .btn-add-cart:disabled {
        background: #ddd;
        color: #888;
        border-color: #ddd;
        cursor: not-allowed;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {
        .detail-product-card {
            padding: 18px;
        }

        .detail-layout {
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .detail-name {
            font-size: 23px;
        }

        .detail-price {
            font-size: 24px;
        }

        .detail-description-box {
            margin-top: 25px;
        }

        .detail-purchase-buttons {
            max-width: 100%;
        }
    }
</style>

<section class="detail-page">

    <div class="detail-container">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('home') }}" class="detail-back">
            ← Kembali ke katalog
        </a>

        {{-- KOTAK UTAMA PRODUK --}}
        <div class="detail-product-card">

            <div class="detail-layout">

                {{-- FOTO PRODUK --}}
                <div class="detail-gallery">

                    <div class="detail-image-container">
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="detail-image"
                        >
                    </div>

                </div>

                {{-- INFORMASI PRODUK --}}
                <div class="detail-information">

                    <p class="detail-category">
                        {{ $product->category }}
                        /
                        {{ $product->subcategory }}
                    </p>

                    <h1 class="detail-name">
                        {{ $product->name }}
                    </h1>

                    <p class="detail-price">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <span class="detail-stock">
                        {{ $product->stock > 0
                            ? 'Stok tersedia: ' . $product->stock
                            : 'Stok habis' }}
                    </span>

                    <hr class="detail-divider">

                    {{-- DETAIL PRODUK --}}
                    <h2 class="detail-section-title">
                        Detail produk
                    </h2>

                    <table class="detail-table">

                        <tr>
                            <td>Brand</td>
                            <td>{{ $product->brand ?: '-' }}</td>
                        </tr>

                        <tr>
                            <td>Kondisi</td>
                            <td>{{ $product->product_condition }}</td>
                        </tr>

                        <tr>
                            <td>Ukuran</td>
                            <td>{{ $product->size ?: '-' }}</td>
                        </tr>

                        <tr>
                            <td>Kategori</td>
                            <td>{{ $product->category }}</td>
                        </tr>

                        <tr>
                            <td>Subkategori</td>
                            <td>{{ $product->subcategory }}</td>
                        </tr>

                    </table>

                    <hr class="detail-divider">

                    {{-- TARGET AUDIENS --}}
                    <h2 class="detail-section-title">
                        Target audiens
                    </h2>

                    <div class="detail-audiences">

                        @forelse ($audiences as $audience)

                            <span class="detail-audience-tag">
                                {{ $audienceLabels[$audience] ?? $audience }}
                            </span>

                        @empty

                            <span class="detail-audience-tag">
                                Belum ditentukan
                            </span>

                        @endforelse

                    </div>

                </div>

            </div>

            {{-- DESKRIPSI PRODUK --}}
            <div class="detail-description-box">

                <h2 class="detail-section-title">
                    Deskripsi produk
                </h2>

                @if ($product->description)

                    <p class="detail-description">
                        {{ $product->description }}
                    </p>

                @else

                    <p class="detail-description-empty">
                        Belum ada deskripsi untuk produk ini.
                    </p>

                @endif

            </div>

        </div>

        {{-- TOMBOL PEMBELIAN DI LUAR KOTAK --}}
        <div class="detail-purchase-buttons">

            <button
                type="button"
                class="btn-checkout"
                {{ $product->stock <= 0 ? 'disabled' : '' }}
            >
                Checkout Sekarang
            </button>

            <button
                type="button"
                class="btn-add-cart"
                {{ $product->stock <= 0 ? 'disabled' : '' }}
            >
                + Masukkan ke Keranjang
            </button>

        </div>

    </div>

</section>

@endsection
