<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    <a href="index.html"><img src="/admin_assets/assets/images/logo/logo.png" alt="Logo"
                            srcset=""></a>
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item active">
                    <a href="{{ route('dashboard') }}" class='sidebar-link'>
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item  ">
                    <a href="{{ route('categori') }}" class='sidebar-link'>
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Categori</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('destination') }}" class='sidebar-link'>
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Destination</span>
                    </a>
                </li>
                <li class="sidebar-item  ">
                    <a href="{{ route('package') }}" class='sidebar-link'>
                        <i class="fa-solid fa-box-open"></i>
                        <span>Package</span>
                    </a>
                </li>
                <li class="sidebar-item  ">
                    <a href="{{ route('categori') }}" class='sidebar-link'>
                        <i class="fa-solid fa-comments"></i>
                        <span>Review</span>
                    </a>
                </li>
                <li class="sidebar-item  ">
                    <a href="{{ route('user') }}" class='sidebar-link'>
                        <i class="fa-solid fa-users"></i>
                        <span>User</span>
                    </a>
                </li>
                <li class="sidebar-item  ">
                    <a href="{{ route('staff') }}" class='sidebar-link'>
                        <i class="fa-solid fa-user-tag"></i>
                        <span>Staff</span>
                    </a>
                </li>
                <li class="sidebar-title">Transaction</li>
                <li class="sidebar-item  ">
                    <a href="{{ route('booking') }}" class='sidebar-link'>
                        <i class="fa-solid fa-file-invoice"></i>
                        <span>Booking</span>
                    </a>
                </li>
                <li class="sidebar-item  ">
                    <a href="{{ route('laporan') }}" class='sidebar-link'>
                        <i class="fa-solid fa-calendar-days"></i>
                        <span>Laporan</span>
                    </a>
                </li>
            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
