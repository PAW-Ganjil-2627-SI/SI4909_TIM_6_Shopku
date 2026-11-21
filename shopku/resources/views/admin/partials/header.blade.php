@auth
<header class="admin-header">
    <div class="admin-header-container">

        {{-- LOGO --}}
        <a href="{{ route('admin.dashboard') }}" class="admin-logo">
            ShopKu
            <span>ADMIN</span>
        </a>

        {{-- NAVIGATION --}}
        <nav class="admin-navigation">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

          <a href="{{ route('admin.products.create') }}"
            class="{{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
            Kelola Produk
          </a>

            <a href="{{ url('/') }}" target="_blank">
                Lihat Toko
            </a>
        </nav>

        {{-- ADMIN PROFILE --}}
        <div class="admin-header-profile">

            <div class="admin-profile-info">
                <span class="admin-profile-label">Administrator</span>
                <strong>{{ auth()->user()->name }}</strong>
            </div>

            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="admin-logout">
                    Logout
                </button>
            </form>

        </div>

    </div>
</header>
@endauth
