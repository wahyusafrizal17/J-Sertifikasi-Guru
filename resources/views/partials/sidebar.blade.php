<ul class="navbar-nav bg-white shadow sidebar sidebar-light accordion" id="accordionSidebar" style="border-right: 1px solid #eee;">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center py-4" href="/">
        <div class="sidebar-brand-icon">
            <img src="/assets/img/logo/logo.png" style="max-height: 60px; width: auto;">
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2" href="/">
            <i class="fas fa-fw fa-tachometer-alt text-primary"></i>
            <span class="fw-semibold">Dashboard</span>
        </a>
    </li>

    @if (auth()->user()->role->role == 'Administrator')
        <hr class="sidebar-divider">
        <div class="sidebar-heading text-muted px-3 small text-uppercase">Data Master</div>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="/data-guru">
                <i class="fas fa-fw fa-person-chalkboard text-success"></i>
                <span>Data Guru</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="/data-prestasi">
                <i class="fas fa-fw fa-trophy text-warning"></i>
                <span>Data Prestasi Guru</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="/data-sertifikasi">
                <i class="fas fa-fw fa-address-card text-info"></i>
                <span>Data Sertifikasi Guru</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading text-muted px-3 small text-uppercase">Tindakan</div>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="/pesan">
                <i class="fas fa-fw fa-envelope text-danger"></i>
                <span>Pesan</span>
            </a>
        </li>
    @else
        <hr class="sidebar-divider">
        <div class="sidebar-heading text-muted px-3 small text-uppercase">Data Master</div>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="/guru">
                <i class="fas fa-fw fa-person-chalkboard text-success"></i>
                <span>Data Guru</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading text-muted px-3 small text-uppercase">Tindakan</div>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="/pesan">
                <i class="fas fa-fw fa-envelope text-danger"></i>
                <span>Pesan</span>
            </a>
        </li>
    @endif
</ul>
