<aside class="sidebar">
    <button type="button" class="sidebar-close-btn">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>
    <div>
        <a href="{{ route('admin.index') }}" class="sidebar-logo">
            {{-- <h4>Taif</h4> --}}
            <img src="{{ asset('front/images/navLogo.png') }}" alt="site logo" class="light-logo">
            <img src="{{ asset('front/images/navLogo.png') }}" alt="site logo" class="dark-logo">
            <img src="{{ asset('front/images/navLogo.png') }}" alt="site logo" class="logo-icon">
        </a>
    </div>
    <div class="sidebar-menu-area">
        <ul class="sidebar-menu" id="sidebar-menu">
            {{-- Dashboard --}}
            <li>
                <a href="{{ route('admin.index') }}">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- Orders --}}
            <li>
                <a href="{{ route('admin.orders.index') }}">
                    <iconify-icon icon="solar:bag-4-outline" class="menu-icon"></iconify-icon>
                    <span>Orders</span>
                </a>
            </li>

            {{-- Countries --}}
            <li>
                <a href="{{ route('admin.countries.index') }}">
                    <iconify-icon icon="solar:global-outline" class="menu-icon"></iconify-icon>
                    <span>Countries</span>
                </a>
            </li>

        </ul>
    </div>
</aside>
