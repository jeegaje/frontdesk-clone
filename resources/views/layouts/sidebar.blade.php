<div class="sidebar-wrapper active ps ps--active-y">
    <div class="sidebar-header">
        <div class="d-flex justify-content-between">
            <div class="logo">
                <a href="#">
                    {{-- <img src="{{ asset('src/images/logo/logo.png') }}" alt="Logo" srcset=""> --}}
                    <h4>FRONTDESK</h3>
                </a>
            </div>
            <div class="toggler">
                <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
            </div>
        </div>
    </div>
    <div class="sidebar-menu">
        <ul class="menu">
            @canany(['view-admin-menu', 'view-operator-menu'])
                <li class="sidebar-item {{ Request::is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item {{ Request::is('queue-counter') ? 'active' : '' }}">
                    <a href="{{ route('queue-counter') }}" class='sidebar-link'>
                        <i class="bi bi-collection-play-fill"></i>
                        <span>Queue Counter</span>
                    </a>
                </li>

                <li class="sidebar-item {{ Request::is('service') || Request::is('service-detail/*') ? 'active' : '' }}">
                    <a href="{{ route('service') }}" class='sidebar-link'>
                        <i class="bi bi-ui-checks"></i>
                        <span>Service List</span>
                    </a>
                </li>
            @endcanany

            @can('view-admin-menu')
                <li
                    class="sidebar-item has-sub {{ Request::is('master-data/status') || Request::is('master-data/status/*') || Request::is('master-data/type') || Request::is('master-data/type/*') || Request::is('master-data/category') || Request::is('master-data/category/*') || Request::is('master-data/problems') || Request::is('master-data/problems/*') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i class="bi bi-stack"></i>
                        <span>Master Data</span>
                    </a>
                    <ul
                        class="submenu {{ Request::is('master-data/status') || Request::is('master-data/status/*') || Request::is('master-data/type') || Request::is('master-data/type/*') || Request::is('master-data/category') || Request::is('master-data/category/*') || Request::is('master-data/problems') || Request::is('master-data/problems/*') ? 'submenu-open active' : '' }}">
                        <li
                            class="submenu-item {{ Request::is('master-data/status') || Request::is('master-data/status/*') ? 'active' : '' }}">
                            <a href="{{ route('masterDataStatus') }}">Service Status</a>
                        </li>
                        <li
                            class="submenu-item {{ Request::is('master-data/category') || Request::is('master-data/category/*') ? 'active' : '' }}">
                            <a href="{{ route('category.index') }}">Service Category</a>
                        </li>
                        <li
                            class="submenu-item {{ Request::is('master-data/type') || Request::is('master-data/type/*') ? 'active' : '' }}">
                            <a href="{{ route('masterData.type.index') }}">Service Type</a>
                        </li>
                        <li
                            class="submenu-item {{ Request::is('master-data/problems') || Request::is('master-data/problems/*') ? 'active' : '' }}">
                            <a href="{{ route('problems.index') }}">Service Problem</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item {{ Request::is('manage-user') || Request::is('manage-user/*') ? 'active' : '' }}">
                    <a href="{{ route('manageUser') }}" class='sidebar-link'>
                        <i class="bi bi-people-fill"></i>
                        <span>Manage User</span>
                    </a>
                </li>

                <li class="sidebar-item {{ Request::is('activity-log') ? 'active' : '' }}">
                    <a href="{{ route('activity-log') }}" class='sidebar-link'>
                        <i class="bi bi-clock-fill"></i>
                        <span>Log Activity</span>
                    </a>
                </li>

                <li class="sidebar-item {{ Request::is('feedback') ? 'active' : '' }}">
                    <a href="{{ route('feedback') }}" class='sidebar-link'>
                        <i class="bi bi-pencil-square"></i>
                        <span>Feedback</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="#" class='sidebar-link'>
                        <i class="bi bi-gear-fill"></i>
                        <span>Settings</span>
                    </a>
                </li>
            @endcan
        </ul>
    </div>
    <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>

    {{-- <div class="position-absolute bottom-0 start-0 px-5">
        <p>
            Made with
            <span class="text-danger text-sm mx-1">
                <i class="bi bi-heart-fill"></i>
            </span>
        </p>
    </div> --}}
</div>
