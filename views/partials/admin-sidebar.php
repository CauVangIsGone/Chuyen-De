<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Welcome</div>
            <a class="nav-link" href="<?= e(url('/admin')) ?>">
                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                Dashboard
            </a>
            <div class="sb-sidenav-menu-heading">Function</div>

            <a class="nav-link" href="<?= e(url('/admin/categories')) ?>">
                <div class="sb-nav-link-icon"></div>
                Categories
            </a>
            <a class="nav-link" href="<?= e(url('/admin/products')) ?>">
                <div class="sb-nav-link-icon"></div>
                Products
            </a>
            <a class="nav-link" href="<?= e(url('/admin/orders')) ?>">
                <div class="sb-nav-link-icon"></div>
                Order
            </a>
            <a class="nav-link" href="<?= e(url('/admin/users')) ?>">
                <div class="sb-nav-link-icon"></div>
                User
            </a>
            <a class="nav-link" href="<?= e(url('/admin/feedback')) ?>">
                <div class="sb-nav-link-icon"></div>
                Feedback
            </a>

            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                <div class="sb-nav-link-icon"></div>
                Statistic
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <a class="nav-link" href="<?= e(url('/admin/statistics?range=7d')) ?>">Last 7 Days</a>
                    <a class="nav-link" href="<?= e(url('/admin/statistics?range=30d')) ?>">Last 30 Days</a>
                    <a class="nav-link" href="<?= e(url('/admin/statistics?range=90d')) ?>">Last 90 Days</a>
                    <a class="nav-link" href="<?= e(url('/admin/statistics?range=1y')) ?>">Last 365 Days</a>
                </nav>
            </div>

            <form method="post" action="<?= e(url('/logout')) ?><?= csrf_field() ?>">
                <button type="submit" class="nav-link btn btn-link text-start w-100 border-0">
                    <div class="sb-nav-link-icon"></div>
                    Logout
                </button>
            </form>
        </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">Logged in as:</div>
        <?= e(($_SESSION['name'] ?? '') !== '' ? $_SESSION['name'] : 'Admin') ?>
    </div>
</nav>
