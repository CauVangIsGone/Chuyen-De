<?php $cartCount = \App\Services\Cart::fromCookie($_COOKIE['cart'] ?? null)->count(); ?>
<header class="header" data-header>
    <div class="container">

      <h1>
        <a href="<?= e(url('/')) ?>" class="logo">CauVang Bakery<span class="span">.</span></a>
      </h1>

      <nav class="navbar" data-navbar>
        <ul class="navbar-list">

          <li class="nav-item">
            <a href="<?= e(url('/')) ?>" class="navbar-link" data-nav-link>Home</a>
          </li>

          <li class="nav-item">
            <a href="<?= e(url('/#about')) ?>" class="navbar-link" data-nav-link>About Us</a>
          </li>

          <li class="nav-item">
            <a href="<?= e(url('/menu')) ?>" class="navbar-link" data-nav-link>Menu</a>
          </li>

          <li class="nav-item">
            <a href="<?= e(url('/feedback')) ?>" class="navbar-link" data-nav-link>Contact Us</a>
          </li>

          <?php if (!empty($_SESSION['name'])): ?>
          <li class="nav-item">
            <a href="<?= e(url('/account')) ?>" class="navbar-link" data-nav-link><?= e($_SESSION['name']) ?></a>
          </li>
          <li class="nav-item">
            <form method="post" action="<?= e(url('/logout')) ?><?= csrf_field() ?>" class="nav-form">
              <button type="submit" class="navbar-link nav-link-btn" data-nav-link>Logout</button>
            </form>
          </li>
          <?php else: ?>
          <li class="nav-item">
            <a href="<?= e(url('/login')) ?>" class="navbar-link" data-nav-link>Login</a>
          </li>
          <?php endif; ?>

        </ul>
      </nav>

      <div class="header-btn-group">
        <a href="<?= e(url('/cart')) ?>"><button class="btn btn-hover">Your Cart <span class="cart-badge"><?= e($cartCount) ?></span></button></a>

        <button class="nav-toggle-btn" aria-label="Toggle Menu" data-menu-toggle-btn>
          <span class="line top"></span>
          <span class="line middle"></span>
          <span class="line bottom"></span>
        </button>
      </div>

    </div>
</header>

<div class="search-container" data-search-container>

  <div class="search-box">
    <input type="search" name="search" aria-label="Search here" placeholder="Type To Search..."
      class="search-input">

    <button class="search-submit" aria-label="Submit search" data-search-submit-btn>
      <ion-icon name="search-outline"></ion-icon>
    </button>
  </div>

  <button class="search-close-btn" aria-label="Cancel search" data-search-close-btn></button>

</div>
