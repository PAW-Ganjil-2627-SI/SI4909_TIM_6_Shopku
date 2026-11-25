@extends('layouts.app')

@section('title', 'ShopKu - Temukan Barang Favoritmu')

@section('content')

@php
    $selectedAudiences = (array) request()->query('audience', []);
@endphp

{{-- HERO SECTION --}}
<section class="hero">

    <div class="hero-content">

        <h1>
            Mau jual baju bekas atau barang bekas?
        </h1>

        <button class="hero-button">
            Mulai jualan sekarang
        </button>

        <a href="#" class="hero-link">
            Mau tahu gimana caranya? Cek di sini
        </a>

    </div>

</section>


{{-- PRODUCT SECTION --}}
<section class="product-section">

    <div class="product-container">

        {{-- PRODUCT HEADER --}}
        <div class="product-header">

            <h2>Temukan barang favoritmu</h2>

            <a href="{{ route('home') }}" class="see-all">
                Lihat semua
            </a>

        </div>


        {{-- ACTIVE FILTER --}}
        @if(request()->hasAny(['audience', 'category', 'subcategory', 'brand']))

            <div class="active-filter">

                <div class="active-filter-info">

                    <span class="active-filter-label">
                        Filter:
                    </span>

                    {{-- ACTIVE AUDIENCE FILTERS --}}
                    @foreach($selectedAudiences as $audience)

                        <span class="filter-chip">
                            {{ $audience === 'Anak' ? 'Anak-anak' : $audience }}
                        </span>

                    @endforeach

                    {{-- ACTIVE CATEGORY --}}
                    @if(request('category'))
                        <span class="filter-chip">
                            {{ request('category') }}
                        </span>
                    @endif

                    {{-- ACTIVE SUBCATEGORY --}}
                    @if(request('subcategory'))
                        <span class="filter-chip">
                            {{ request('subcategory') }}
                        </span>
                    @endif

                    {{-- ACTIVE BRAND --}}
                    @if(request('brand'))
                        <span class="filter-chip">
                            {{ request('brand') }}
                        </span>
                    @endif

                </div>

                <a href="{{ route('home') }}" class="clear-filter">
                    <span>&times;</span>
                    Hapus semua filter
                </a>

            </div>

        @endif


        {{-- PRODUCT GRID --}}
        <div class="product-grid">

            @forelse ($products as $product)

                <div class="product-card">

                    {{-- PRODUCT IMAGE --}}
                    <div class="product-image">

                        <a href="{{ route('products.show', $product->id) }}" class="product-link">

                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                            >

                        </a>

                        {{-- LIKE BUTTON --}}
                        <button class="like-button" type="button">

                            <span class="heart-icon">♡</span>

                            <span class="like-count">
                                {{ $product->likes }}
                            </span>

                        </button>

                    </div>


                    {{-- PRODUCT INFORMATION --}}
                    <div class="product-info">

                        <h3> 
                            <a href="{{ route('products.show', $product->id) }}" style="color: inherit; text-decoration: none;">
                                      {{ $product->name }}
                            </a>
                        </h3>

                        <p class="product-condition">
                            {{ $product->product_condition }}
                        </p>

                        <p class="product-price">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <p class="product-size">
                            {{ $product->size ?? '-' }}
                        </p>

                    </div>

                </div>

            @empty

                {{-- EMPTY STATE --}}
                <div class="empty-products">

                    <div class="empty-products-icon">
                        <span>⌕</span>
                    </div>

                    <h3>Produk tidak ditemukan</h3>

                    <p>
                        Belum ada produk yang sesuai dengan filter pilihanmu.
                    </p>

                    <a
                        href="{{ route('home') }}"
                        class="empty-products-button"
                    >
                        Lihat semua produk
                    </a>

                </div>

            @endforelse

        </div>


        {{-- SEE MORE BUTTON --}}
        <div class="see-more-container">

            <button class="see-more-button">
                Lihat lebih banyak
            </button>

        </div>


        {{-- CATEGORIES AND BRANDS --}}
        <div class="discovery-section">


            {{-- MOST POPULAR CATEGORIES --}}
            <div class="discovery-box">

                <h2>
                    Most popular categories
                </h2>

                <div class="tag-container">

                    {{-- WANITA --}}
                    <a
                        href="{{ request()->fullUrlWithQuery([
                            'audience' => array_values(array_unique(array_merge(
                                $selectedAudiences,
                                ['Wanita']
                            )))
                        ]) }}"
                        class="category-tag"
                    >
                        Wanita
                    </a>


                    {{-- PRIA --}}
                    <a
                        href="{{ request()->fullUrlWithQuery([
                            'audience' => array_values(array_unique(array_merge(
                                $selectedAudiences,
                                ['Pria']
                            )))
                        ]) }}"
                        class="category-tag"
                    >
                        Pria
                    </a>


                    {{-- ANAK-ANAK --}}
                    <a
                        href="{{ request()->fullUrlWithQuery([
                            'audience' => array_values(array_unique(array_merge(
                                $selectedAudiences,
                                ['Anak']
                            )))
                        ]) }}"
                        class="category-tag"
                    >
                        Anak-anak
                    </a>


                    {{-- SUBCATEGORY --}}
                    <a
                        href="{{ request()->fullUrlWithQuery(['subcategory' => 'Sepatu']) }}"
                        class="category-tag"
                    >
                        Sepatu
                    </a>

                    <a
                        href="{{ request()->fullUrlWithQuery(['subcategory' => 'Tas']) }}"
                        class="category-tag"
                    >
                        Tas
                    </a>

                    <a
                        href="{{ request()->fullUrlWithQuery(['subcategory' => 'Atasan']) }}"
                        class="category-tag"
                    >
                        Tops
                    </a>

                    <a
                        href="{{ request()->fullUrlWithQuery(['subcategory' => 'Jaket']) }}"
                        class="category-tag"
                    >
                        Jackets
                    </a>

                    <a
                        href="{{ request()->fullUrlWithQuery(['subcategory' => 'Dress']) }}"
                        class="category-tag"
                    >
                        Dresses
                    </a>


                    {{-- CATEGORY --}}
                    <a
                        href="{{ request()->fullUrlWithQuery(['category' => 'Elektronik']) }}"
                        class="category-tag"
                    >
                        Elektronik
                    </a>

                    <a
                        href="{{ request()->fullUrlWithQuery(['category' => 'Rumah']) }}"
                        class="category-tag"
                    >
                        Beranda
                    </a>

                    <a
                        href="{{ request()->fullUrlWithQuery(['category' => 'Olahraga']) }}"
                        class="category-tag"
                    >
                        Olahraga
                    </a>

                </div>

            </div>


            {{-- BEST SELLING BRANDS --}}
            <div class="discovery-box">

                <h2>
                    Best selling brands
                </h2>

                <div class="tag-container">

                    @foreach ([
                        'Nike',
                        'Adidas',
                        'Uniqlo',
                        'H&M',
                        'Zara',
                        "Levi's",
                        'Converse',
                        'Vans',
                        'Puma',
                        'New Balance'
                    ] as $brand)

                        <a
                            href="{{ request()->fullUrlWithQuery(['brand' => $brand]) }}"
                            class="brand-tag"
                        >
                            {{ $brand }}
                        </a>

                    @endforeach

                </div>

            </div>


        </div>

    </div>

</section>

@endsection


@section('scripts')

<script>

const likeButtons = document.querySelectorAll(".like-button");

likeButtons.forEach(function(button) {

    button.addEventListener("click", function(event) {

        event.preventDefault();
        event.stopPropagation();

        // Ambil jumlah like
        const countElement = button.querySelector(".like-count");

        // Ambil angka
        let currentCount = parseInt(countElement.textContent);

        // Cek apakah produk sudah di-like
        if (button.classList.contains("liked")) {

            // UNLIKE
            currentCount--;

            // Tampilkan jumlah baru
            countElement.textContent = currentCount;

            // Hapus status liked
            button.classList.remove("liked");

            // Kembalikan icon menjadi outline
            button.querySelector(".heart-icon").textContent = "♡";

        } else {

            // LIKE
            currentCount++;

            // Tampilkan jumlah baru
            countElement.textContent = currentCount;

            // Tambahkan status liked
            button.classList.add("liked");

            // Ubah icon menjadi hati penuh
            button.querySelector(".heart-icon").textContent = "♥";

        }

    });

});

</script>

@endsection
