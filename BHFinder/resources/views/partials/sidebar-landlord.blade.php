@php
    $currentRoute = Route::currentRouteName();
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('landlord.dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light">BoardingHub</span>
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('landlord.dashboard') }}" class="nav-link {{ $currentRoute == 'landlord.dashboard' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Rooms dropdown -->
                <li class="nav-item has-treeview {{ in_array($currentRoute, ['landlord.solo','landlord.dou','landlord.squad','landlord.alltype']) ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ in_array($currentRoute, ['landlord.solo','landlord.dou','landlord.squad','landlord.alltype']) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bed"></i>
                        <p>
                            Rooms
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('landlord.solo') }}" class="nav-link {{ $currentRoute == 'landlord.solo' ? 'active' : '' }}">
                                <i class="fas fa-user nav-icon"></i>
                                <p>Solo</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('landlord.dou') }}" class="nav-link {{ $currentRoute == 'landlord.dou' ? 'active' : '' }}">
                                <i class="fas fa-users nav-icon"></i>
                                <p>Dou</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('landlord.squad') }}" class="nav-link {{ $currentRoute == 'landlord.squad' ? 'active' : '' }}">
                                <i class="fas fa-users nav-icon"></i>
                                <p>Squad</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('landlord.alltype') }}" class="nav-link {{ $currentRoute == 'landlord.alltype' ? 'active' : '' }}">
                                <i class="fas fa-th nav-icon"></i>
                                <p>All Type</p>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>
