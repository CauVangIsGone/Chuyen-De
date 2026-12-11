<section class="section section-divider white food-menu product-detail">
  <div class="container">
    <div class="card product-detail__card">
      <div class="product-detail__media">
        <img src="<?= e($product['thumbnail']) ?>" alt="<?= e($product['title']) ?>" width="400" height="400">
      </div>
      <div class="product-detail__info">
        <?php require __DIR__ . '/../partials/flashes.php'; ?>
        <p class="category"><?= e($product['category_name']) ?></p>
        <h1 class="h2 product-detail__title"><?= e($product['title']) ?></h1>
        <p class="product-detail__prices">
          <data class="detailprice" value="<?= e((int) $product['discount']) ?>"><?= e(money((int) $product['discount'])) ?></data>
          <del class="detaildel"><?= e(money((int) $product['price'])) ?></del>
        </p>
        <?php if (trim((string) $product['description']) !== ''): ?>
        <p class="product-detail__desc"><?= nl2br(e(plain_text((string) $product['description']))) ?></p>
        <?php endif; ?>
        <form method="post" action="<?= e(url('/cart/add')) ?>" class="product-detail__form"><?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= e((int) $product['id']) ?>">
          <button type="submit" class="btn">Add to cart</button>
        </form>
      </div>
    </div>
  </div>
</section>
