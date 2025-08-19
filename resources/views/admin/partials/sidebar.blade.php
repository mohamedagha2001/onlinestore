<aside class="left-sidebar">
  <!-- Sidebar scroll-->
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between">
      <a href="{{route('home')}}" class="text-nowrap logo-img">
        <img src="{{asset(str_replace('public', 'storage', $siteSettings->favicon))}}" alt="logo" width="25%" />
        <i><b>feel the luxury</b></i>
      </a>
      <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
        <i class="ti ti-x fs-6"></i>
      </div>
    </div>
    <!-- Sidebar navigation-->
    <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
      <ul id="sidebarnav">
        <li class="nav-small-cap">
          <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
          <span class="hide-menu">Home</span>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link" href="{{route('admin.dashboard')}}" aria-expanded="false">
            <i class="ti ti-atom"></i>
            <span class="hide-menu">Dashboard</span>
          </a>
        </li>



        <li class="sidebar-item">
          <a class="sidebar-link has-arrow justify-content-between" href="javascript:void(0)" aria-expanded="false"
            data-bs-toggle="collapse" data-bs-target="#products-collapse">
            <div class="d-flex align-items-center gap-3">
              <span class="d-flex">
                <i class="ti ti-aperture"></i>
              </span>
              <span class="hide-menu">Products</span>
            </div>
          </a>
          <ul id="products-collapse" class="collapse {{ request()->routeIs('admin.products.*') ? 'show' : '' }}">
            <li class="sidebar-item {{ request()->routeIs('admin.products.index') ? 'active' : '' }}">
              <a class="sidebar-link" href="{{ route('admin.products.index') }}">
                <i class="ti ti-list"></i>
                <span class="hide-menu">All Products</span>
              </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
              <a class="sidebar-link" href="{{ route('admin.products.create') }}">
                <i class="ti ti-plus"></i>
                <span class="hide-menu">Create New</span>
              </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('admin.products.archive') ? 'active' : '' }}">
              <a class="sidebar-link" href="{{ route('admin.products.archive') }}">
                <i class="ti ti-archive"></i>
                <span class="hide-menu">Archived Products</span>
              </a>
            </li>
          </ul>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link has-arrow justify-content-between" href="javascript:void(0)" aria-expanded="false"
            data-bs-toggle="collapse" data-bs-target="#category-collapse">
            <div class="d-flex align-items-center gap-3">
              <span class="d-flex">
                <i class="ti ti-aperture"></i>
              </span>
              <span class="hide-menu">Categories</span>
            </div>
          </a>
          <ul id="category-collapse" class="collapse {{ request()->routeIs('admin.categories.*') ? 'show' : '' }}">
            <li class="sidebar-item {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
              <a class="sidebar-link" href="{{ route('admin.categories.index') }}">
                <i class="ti ti-list"></i>
                <span class="hide-menu">All Categories</span>
              </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.categories.create') ? 'active' : '' }}">
              <a class="sidebar-link" href="{{ route('admin.categories.create') }}">
                <i class="ti ti-plus"></i>
                <span class="hide-menu">Create New</span>
              </a>
            </li>
          </ul>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link" href="{{ route('admin.coupons.index') }}" aria-expanded="false">
            <i class="bi bi-tag"></i>
            <span class="hide-menu">Coupons</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link" href="{{route('admin.settings')}}" aria-expanded="false">
            <i class="bi bi-gear-wide-connected"></i>
            <span class="hide-menu">Site Settings</span>
          </a>
        </li>

      </ul>
    </nav>
    <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>