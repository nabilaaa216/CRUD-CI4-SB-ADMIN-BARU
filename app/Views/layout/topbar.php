<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Toggle Sidebar -->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Brand -->
    <a class="navbar-brand ps-3" href="<?= base_url('/') ?>">Zilva Fashion</a>

    <!-- SEARCH BAR -->
    <form class="d-none d-md-inline-block form-inline ms-auto me-3" action="/search" method="get">
        <div class="input-group">
            <input
                name="q"
                class="form-control"
                type="text"
                placeholder="Search..."
                aria-label="Search"
                value="<?= esc(service('request')->getGet('q')) ?>"
            >
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </form>

    <!-- USER INFO -->
    <?php if (session()->get('logged_in')) : ?>
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown"
                   href="#" role="button" data-bs-toggle="dropdown"
                   aria-expanded="false">
                    <i class="fas fa-user fa-fw"></i>
                    <?= esc(session('nama_kasir')) ?>
                </a>

                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li>
                        <span class="dropdown-item-text text-muted">
                            Role: <?= ucfirst(session('role')) ?>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger"
                           href="<?= base_url('logout') ?>"
                           onclick="return confirm('Yakin mau logout?')">
                            Logout
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    <?php endif; ?>
</nav>
