<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('rental.index') }}" class="brand-link">
            <span class="brand-text fw-light">Rental Mobil</span>
        </a>
    </div>

    <div class="sidebar-search" role="search">
        <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
        <input type="search" id="sidebar-search-input" class="form-control form-control-sm" placeholder="Filter menu…"
            autocomplete="off" data-lte-toggle="sidebar-search" data-lte-target="#navigation" />
        <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
            No matching pages.
        </p>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-house"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item menu-open">
                    <a href="#" class="nav-link active">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>
                            Data Master
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('mobil.index') }}"
                                class="nav-link {{ request()->is('mobil*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Mobil</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pelanggan.index') }}"
                                class="nav-link {{ request()->is('pelanggan*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Pelanggan</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('rental.index') }}"
                        class="nav-link {{ request()->is('rental*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bag-dash"></i>
                        <p>Rental</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>