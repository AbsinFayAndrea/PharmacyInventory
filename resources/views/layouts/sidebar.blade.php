<!-- Start::main-sidebar-header -->
<div class="main-sidebar-header">
    <a href="{{ route('dashboard') }}" class="header-logo flex items-center gap-2">
        <span class="avatar avatar-sm bg-primary text-white rounded-md font-bold flex items-center justify-center">
            <i class="ri-capsule-line text-lg"></i>
        </span>
        <span class="desktop-logo font-bold text-[0.95rem] tracking-tight text-defaulttextcolor dark:text-white">
            PharmaCare
        </span>
        <span class="desktop-dark font-bold text-[0.95rem] tracking-tight text-white">
            PharmaCare
        </span>
    </a>
</div>
<!-- End::main-sidebar-header -->

<!-- Start::main-sidebar -->
<div class="main-sidebar" id="sidebar-scroll">
    <nav class="main-menu-container nav nav-pills flex-column sub-open">
        <div class="slide-left" id="slide-left">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
            </svg>
        </div>
        <ul class="main-menu">
            <li class="slide__category"><span class="category-name">Main</span></li>

            <li class="slide {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="side-menu__item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="ri-dashboard-line side-menu__icon text-[1.1rem]"></i>
                    <span class="side-menu__label">Dashboard</span>
                </a>
            </li>

            <li class="slide {{ request()->routeIs('sales.create') ? 'active' : '' }}">
                <a href="{{ route('sales.create') }}" class="side-menu__item {{ request()->routeIs('sales.create') ? 'active' : '' }}">
                    <i class="ri-shopping-cart-2-line side-menu__icon text-[1.1rem]"></i>
                    <span class="side-menu__label">POS / New Sale</span>
                </a>
            </li>

            <li class="slide {{ request()->routeIs('sales.index', 'sales.show') ? 'active' : '' }}">
                <a href="{{ route('sales.index') }}" class="side-menu__item {{ request()->routeIs('sales.index', 'sales.show') ? 'active' : '' }}">
                    <i class="ri-receipt-line side-menu__icon text-[1.1rem]"></i>
                    <span class="side-menu__label">Sales Transactions</span>
                </a>
            </li>

            <li class="slide__category"><span class="category-name">Inventory & Master Data</span></li>

            <li class="slide {{ request()->routeIs('medicines.*') ? 'active' : '' }}">
                <a href="{{ route('medicines.index') }}" class="side-menu__item {{ request()->routeIs('medicines.*') ? 'active' : '' }}">
                    <i class="ri-medicine-bottle-line side-menu__icon text-[1.1rem]"></i>
                    <span class="side-menu__label">Medicines</span>
                </a>
            </li>

            <li class="slide {{ request()->routeIs('batches.index', 'batches.adjust*') ? 'active' : '' }}">
                <a href="{{ route('batches.index') }}" class="side-menu__item {{ request()->routeIs('batches.index', 'batches.adjust*') ? 'active' : '' }}">
                    <i class="ri-stack-line side-menu__icon text-[1.1rem]"></i>
                    <span class="side-menu__label">Batches & Expiry</span>
                </a>
            </li>

            @can('manage-inventory')
                <li class="slide {{ request()->routeIs('batches.create') ? 'active' : '' }}">
                    <a href="{{ route('batches.create') }}" class="side-menu__item {{ request()->routeIs('batches.create') ? 'active' : '' }}">
                        <i class="ri-inbox-archive-line side-menu__icon text-[1.1rem]"></i>
                        <span class="side-menu__label">Receive Stock</span>
                    </a>
                </li>
            @endcan

            <li class="slide {{ request()->routeIs('batches.movements') ? 'active' : '' }}">
                <a href="{{ route('batches.movements') }}" class="side-menu__item {{ request()->routeIs('batches.movements') ? 'active' : '' }}">
                    <i class="ri-arrow-left-right-line side-menu__icon text-[1.1rem]"></i>
                    <span class="side-menu__label">Stock Movements</span>
                </a>
            </li>

            <li class="slide {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <a href="{{ route('suppliers.index') }}" class="side-menu__item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <i class="ri-truck-line side-menu__icon text-[1.1rem]"></i>
                    <span class="side-menu__label">Suppliers</span>
                </a>
            </li>

            @if(auth()->user()->isAdmin())
                <li class="slide__category"><span class="category-name">Reports & Administration</span></li>

                <li class="slide {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                    <a href="{{ route('reports.sales') }}" class="side-menu__item {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                        <i class="ri-bar-chart-2-line side-menu__icon text-[1.1rem]"></i>
                        <span class="side-menu__label">Sales Report</span>
                    </a>
                </li>

                <li class="slide {{ request()->routeIs('reports.expiring') ? 'active' : '' }}">
                    <a href="{{ route('reports.expiring') }}" class="side-menu__item {{ request()->routeIs('reports.expiring') ? 'active' : '' }}">
                        <i class="ri-alarm-warning-line side-menu__icon text-[1.1rem]"></i>
                        <span class="side-menu__label">Expiry & Low-Stock</span>
                    </a>
                </li>

                <li class="slide {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                    <a href="{{ route('audit-logs.index') }}" class="side-menu__item {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                        <i class="ri-shield-check-line side-menu__icon text-[1.1rem]"></i>
                        <span class="side-menu__label">Audit Trail</span>
                    </a>
                </li>

                <li class="slide {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}" class="side-menu__item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="ri-user-settings-line side-menu__icon text-[1.1rem]"></i>
                        <span class="side-menu__label">User Management</span>
                    </a>
                </li>
            @endif
        </ul>
        <div class="slide-right" id="slide-right">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
            </svg>
        </div>
    </nav>
</div>
<!-- End::main-sidebar -->
