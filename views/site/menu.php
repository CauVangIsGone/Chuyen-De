<section class="section section-divider white food-menu" id="food-menu">
        <div class="container">

        </div>
        <div class="container">

          <p class="section-subtitle">Menu</p>

          <h2 class="h2 section-title">
            <span class="span"><?= e($heading) ?></span>
          </h2>
          <ul class="fiter-list">
          <?php foreach ($categories as $item): ?>
            <li>
              <a href="<?= e(url('/menu?category=' . $item['id'])) ?>"> <button class="filter-btn">  <?= e($item['name']) ?> </button> </a>
            </li>
          <?php endforeach; ?>

          </ul>

          <ul class="food-menu-list">

            <?php foreach ($products as $item): ?>
              <li>
                <div class="food-menu-card">

                  <div class="card-banner">
                    <img src="<?= e($item['thumbnail']) ?>" width="300" height="300" loading="lazy"
                       class="w-100">


                  </div>

                  <div class="wrapper">
                    <p class="category"><?= e($item['category_name']) ?></p>

                    <div class="rating-wrapper">
                      <ion-icon name="star"></ion-icon>
                      <ion-icon name="star"></ion-icon>
                      <ion-icon name="star"></ion-icon>
                      <ion-icon name="star"></ion-icon>
                      <ion-icon name="star"></ion-icon>
                    </div>
                  </div>

                  <a href="<?= e(url('/product/' . $item['id'])) ?>"><h3 class="h3 card-title"><?= e($item['title']) ?></h3></a>

                  <div class="price-wrapper">

                    <p class="price-text">Price:</p>

                    <data class="price"> <?= e(number_format((int) $item['discount'], 0, ',', '.')) ?> </data>

                    <del class="del" > <?= e(number_format((int) $item['price'], 0, ',', '.')) ?> </del> <br>

                    <a href="<?= e(url('/product/' . $item['id'])) ?>">   <button class="detail-btn ">Detail</button>  </a>

                  </div>

                </div>
              </li>
            <?php endforeach; ?>

          </ul>


        </div>
      </section>
