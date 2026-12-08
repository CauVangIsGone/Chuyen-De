<main>
    <article>
      <!-- 
        hero
       -->
      
      <section class="hero" id="home">
        <div class="container">

          <div class="hero-content">

            <p class="hero-subtitle">The Best Pastries There Is</p>

            <h2 class="h1 hero-title">We Don't Just Bake, We Create Emotions</h2>

            <p class="hero-text">Food is any substance consumed to provide nutritional support for an organism.</p>

            <button class="btn"><a href="<?= e(url('/menu')) ?>">Order Now</a></button>

          </div>


        </div>

      </section>

      <!--
        promo
      -->
      <section class="section section-divider white promo">
        <div class="container">

          <ul class="promo-list has-scrollbar">

            <li class="promo-item">
              <div class="promo-card">

               

                <h3 class="h3 card-title">Choux</h3>

                <p class="card-text">
                  Food is any substance consumed to provide nutritional support for an organism.
                </p>

                <img src="<?= e(url('images/choux%201.jpg')) ?>" width="300" height="300" loading="lazy" alt="Choux 1"
                  class="w-100 card-banner">

              </div>
            </li>

            <li class="promo-item">
              <div class="promo-card">

                

                <h3 class="h3 card-title">Eclair</h3>

                <p class="card-text">
                  Food is any substance consumed to provide nutritional support for an organism.
                </p>

                <img src="<?= e(url('images/eclair%203.jpg')) ?>" width="300" height="350" loading="lazy" alt="Eclair 3"
                  class="w-100 card-banner">

              </div>
            </li>

            <li class="promo-item">
              <div class="promo-card">

                

                <h3 class="h3 card-title">Tart</h3>

                <p class="card-text">
                  Food is any substance consumed to provide nutritional support for an organism.
                </p>

                <img src="<?= e(url('images/tart%201.jpg')) ?>" width="300" height="300" loading="lazy" alt="Tart 1"
                  class="w-100 card-banner">

              </div>
            </li>

            <li class="promo-item">
              <div class="promo-card">

                
                <h3 class="h3 card-title">Cookies</h3>

                <p class="card-text">
                  Food is any substance consumed to provide nutritional support for an organism.
                </p>

                <img src="<?= e(url('images/cookies%202.jpg')) ?>" width="300" height="300" loading="lazy" alt="Cookies 2"
                  class="w-100 card-banner">

              </div>
            </li>

            <li class="promo-item">
              <div class="promo-card">

               

                <h3 class="h3 card-title">Drinks</h3>

                <p class="card-text">
                  Food is any substance consumed to provide nutritional support for an organism.
                </p>

                <img src="<?= e(url('images/bbtea.png')) ?>" width="300" height="300" loading="lazy" alt="Drinks"
                  class="w-100 card-banner">

              </div>
            </li>

                        <li class="promo-item">
                <div class="promo-card">
  
                  
  
                  <h3 class="h3 card-title">Puff</h3>
  
                  <p class="card-text">
                    Food is any substance consumed to provide nutritional support for an organism.
                  </p>
  
                  <img src="<?= e(url('images/Puff2.png')) ?>" width="300" height="350" loading="lazy" alt="Puff 2"
                    class="w-100 card-banner">
  
                </div>
              </li>

              <li class="promo-item">
                <div class="promo-card">
  
                  
  
                  <h3 class="h3 card-title">Croissant</h3>
  
                  <p class="card-text">
                    Food is any substance consumed to provide nutritional support for an organism.
                  </p>
  
                  <img src="<?= e(url('images/croissant1.jpg')) ?>" width="300" height="350" loading="lazy" alt="croissant1"
                    class="w-100 card-banner">
  
                </div>
              </li>

          </ul>

        </div>
      </section>


      <!-- 
         about
      -->

      <section class="section section-divider gray about" id="about">
        <div class="container">

          <div class="about-banner">
            <img src="<?= e(url('images/about%201.jpg')) ?>" width="509" height="459" loading="lazy" alt="about"
              class="w-100 about-img">
          </div>

          <div class="about-content">

            <h2 class="h2 section-title">
              Pastries and Best Cream Puff
              <span class="span">in Town!</span>
            </h2>

            <p class="section-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
              Nulla risus nisi, auctor quis risus at, aliquet maximus est. 
              Sed vulputate eleifend velit, et imperdiet nulla mattis quis. 
              Sed pulvinar, risus quis commodo pulvinar, sapien massa dictum lacus, eu maximus dui tortor quis felis. 
              Nam quis urna sed felis finibus convallis at interdum nisi. Pellentesque tempor aliquam mollis. 
              Curabitur blandit justo sit amet erat efficitur, at rhoncus augue ornare. 
              Maecenas ullamcorper molestie elit, in pellentesque augue finibus congue. 
              Fusce fringilla a quam non venenatis. Nunc eget maximus nisl.
              Duis pulvinar lectus turpis, et interdum libero hendrerit sit amet. 
              Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. 
              Phasellus sollicitudin odio ut dolor rutrum, eu convallis orci dignissim. 
              Mauris pretium est nisi, vel varius tortor rutrum vitae. 
              Morbi viverra felis tortor. Integer interdum ut nibh vitae semper.
            </p>

            <ul class="about-list"> </ul>

            <p class="hero-subtitle">CauVang Bakery</p>

            <a href="<?= e(url('/menu')) ?>"><button class="btn btn-hover">Order Now</button></a>

          </div>

        </div>
      </section>

      <!--
        MENU
      -->
      <section class="section section-divider white food-menu" id="food-menu">
        <div class="container">

          <p class="section-subtitle">Popular Dishes</p>

          <h2 class="h2 section-title">
            Our Delicious <span class="span">Breads</span>
          </h2>

          <p class="section-text">
            Food is any substance consumed to provide nutritional support for an organism.
          </p>

          <ul class="fiter-list">

            <li>
              <a href="<?= e(url('/menu')) ?>"><button class="filter-btn  active">All</button></a>
            </li>

            <li>
              <a href="<?= e(url('/menu?category=1')) ?>"><button class="filter-btn  ">Choux</button></a>
            </li>

            <li>
              <a href="<?= e(url('/menu?category=2')) ?>"><button class="filter-btn  ">Eclair</button></a>
            </li>

            <li>
              <a href="<?= e(url('/menu?category=3')) ?>"><button class="filter-btn  ">Tart</button></a>
            </li>

            <li>
              <a href="<?= e(url('/menu?category=4')) ?>"><button class="filter-btn  ">Cookies</button></a>
            </li>

            <li>
              <a href="<?= e(url('/menu?category=5')) ?>"><button class="filter-btn  ">Puff</button></a>
            </li>

            <li>
              <a href="<?= e(url('/menu?category=6')) ?>"><button class="filter-btn  ">Drinks</button></a>
            </li>

          </ul>

          <ul class="food-menu-list">

            <li>
              <div class="food-menu-card">

                <div class="card-banner">
                  <img src="<?= e(url('images/choux%203.jpg')) ?>" width="300" height="300" loading="lazy"
                    alt="Choux 3" class="w-100">

                  <div class="badge">-15%</div>

                  <button class="btn food-menu-btn"><a href="<?= e(url('/menu?category=1')) ?>">Order Now</a></button>
                </div>

                <div class="wrapper">
                  <p class="category">Choux</p>

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>
                </div>

                <h3 class="h3 card-title">Creamy Choux</h3>

                <div class="price-wrapper">

                  <p class="price-text">Price:</p>

                  <data class="price">23000d</data>

                  <!--<del class="del" value="30000">30000d</del> -->

                </div>

              </div>
            </li>

            <li>
              <div class="food-menu-card">

                <div class="card-banner">
                  <img src="<?= e(url('images/eclair%202.jpg')) ?>" width="300" height="300" loading="lazy"
                    alt="Eclair 2" class="w-100">

                  <div class="badge">-10%</div>

                  <button class="btn food-menu-btn"><a href="<?= e(url('/menu?category=2')) ?>">Order Now</a></button>
                </div>

                <div class="wrapper">
                  <p class="category">Eclair</p>

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>
                </div>

                <h3 class="h3 card-title">Chocolate Eclair</h3>

                <div class="price-wrapper">

                  <p class="price-text">Price:</p>

                  <data class="price" value="18000">18000d</data>

                  <!--<del class="del">30000</del> -->

                </div>

              </div>
            </li>

            <li>
              <div class="food-menu-card">

                <div class="card-banner">
                  <img src="<?= e(url('images/tart%202.png')) ?>" width="300" height="300" loading="lazy"
                    alt="Tart 2" class="w-100">

                  <div class="badge">-25%</div>

                  <button class="btn food-menu-btn"><a href="<?= e(url('/menu?category=3')) ?>">Order Now</a></button>
                </div>

                <div class="wrapper">
                  <p class="category">Tart</p>

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>
                </div>

                <h3 class="h3 card-title">Egg Tart</h3>

                <div class="price-wrapper">

                  <p class="price-text">Price:</p>

                  <data class="price" value="25000">25000d</data>

                  <!--<del class="del">30000</del> -->

                </div>

              </div>
            </li>

            <li>
              <div class="food-menu-card">

                <div class="card-banner">
                  <img src="<?= e(url('images/eclair%201.jpg')) ?>" width="300" height="300" loading="lazy"
                    alt="Eclair 1" class="w-100">

                  <div class="badge">-20%</div>

                  <button class="btn food-menu-btn"><a href="<?= e(url('/menu?category=2')) ?>">Order Now</a></button>
                </div>

                <div class="wrapper">
                  <p class="category">Eclair</p>

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>
                </div>

                <h3 class="h3 card-title">Strawberry Eclair</h3>

                <div class="price-wrapper">

                  <p class="price-text">Price:</p>

                  <data class="price" value="18000 ">18000d</data>

                 <!-- <del class="del">30000</del> -->

                </div>

              </div>
            </li>

            <li>
              <div class="food-menu-card">

                <div class="card-banner">
                  <img src="<?= e(url('images/choux%202.jpg')) ?>" width="300" height="300" loading="lazy"
                    alt="Choux 2" class="w-100">

                  <div class="badge">-5%</div>

                  <button class="btn food-menu-btn"><a href="<?= e(url('/menu?category=4')) ?>">Order Now</a></button>
                </div>

                <div class="wrapper">
                  <p class="category">Choux</p>

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>
                </div>

                <h3 class="h3 card-title">Matcha Choux</h3>

                <div class="price-wrapper">

                  <p class="price-text">Price:</p>

                  <data class="price" value="26000">26000d</data>

                  <!--<del class="del">30000</del> -->

                </div>

              </div>
            </li>

            <li>
              <div class="food-menu-card">

                <div class="card-banner">
                  <img src="<?= e(url('images/bbtea.png')) ?>" width="300" height="300" loading="lazy"
                    alt="bbtea" class="w-100">

                  <div class="badge">-15%</div>

                  <button class="btn food-menu-btn"><a href="<?= e(url('/menu?category=6')) ?>">Order Now</a></button>
                </div>

                <div class="wrapper">
                  <p class="category">Drinks</p>

                  <div class="rating-wrapper">
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                    <ion-icon name="star"></ion-icon>
                  </div>
                </div>

                <h3 class="h3 card-title">Bubble Tea</h3>

                <div class="price-wrapper">

                  <p class="price-text">Price:</p>

                  <data class="price" value="20000">20000d</data>

                  <!--<del class="del">30000</del> -->

                </div>

              </div>
            </li>

          </ul>


        </div>
      </section>

      <!--
        reviews
      -->
      <section class="section section-divider gray testi">
        <div class="container">

          <p class="section-subtitle">Ratings And Reviews</p>

          <h2 class="h2 section-title">
            Our Customers <span class="span">Reviews</span>
          </h2>

          <p class="section-text">
            Food is any substance consumed to provide nutritional
            support for an organism.
          </p>

          <ul class="testi-list has-scrollbar">

            <li class="testi-item">
              <div class="testi-card">

                <div class="profile-wrapper">

                  <figure class="avatar">
                    <img src="<?= e(url('images/avatar%201.jpg')) ?>" width="80" height="80" loading="lazy" alt="Robert William">
                  </figure>

                  <div>
                    <h3 class="h4 testi-name">Robert William</h3>

                    <p class="testi-title">Reviewer</p>
                  </div>

                </div>

                <blockquote class="testi-text">
                  "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla risus nisi, auctor quis risus at, aliquet maximus est."
                </blockquote>

                <div class="rating-wrapper">
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                </div>

              </div>
            </li>

            <li class="testi-item">
              <div class="testi-card">

                <div class="profile-wrapper">

                  <figure class="avatar">
                    <img src="<?= e(url('images/avatar%202.jpg')) ?>" width="80" height="80" loading="lazy" alt="Julia Barns">
                  </figure>

                  <div>
                    <h3 class="h4 testi-name">Julia Barns</h3>

                    <p class="testi-title">Reviewer</p>
                  </div>

                </div>

                <blockquote class="testi-text">
                  "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla risus nisi, auctor quis risus at, aliquet maximus est."
                </blockquote>

                <div class="rating-wrapper">
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                </div>

              </div>
            </li>

            <li class="testi-item">
              <div class="testi-card">

                <div class="profile-wrapper">

                  <figure class="avatar">
                    <img src="<?= e(url('images/avatar%204.png')) ?>" width="80" height="80" loading="lazy" alt="Joyce Bennett">
                  </figure>

                  <div>
                    <h3 class="h4 testi-name">Joyce Bennett</h3>

                    <p class="testi-title">Reviewer</p>
                  </div>

                </div>

                <blockquote class="testi-text">
                  "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla risus nisi, auctor quis risus at, aliquet maximus est."
                </blockquote>

                <div class="rating-wrapper">
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                  <ion-icon name="star"></ion-icon>
                </div>

              </div>
            </li>

          </ul>

        </div>
      </section>


      <!--
        banner
      -->

      <section class="section section-divider white banner" id="banner">
        <div class="container">

          <ul class="banner-list">

            <li class="banner-item banner-lg">
              <div class="banner-card">

                <img src="<?= e(url('images/banner%201.jpg')) ?>" width="550" height="450" loading="lazy"
                  alt="banner 1" class="banner-img">

                <div class="banner-item-content">
                  <p class="banner-subtitle">50% Off Now!</p>

                  <h3 class="banner-title">From 1.4 To 30.5</h3>

                  <p class="banner-text">Sale off 70% only this week</p>

                  <a href="<?= e(url('/menu')) ?>"><button class="btn">Order Now</button></a>
                </div>

              </div>
            </li>

            <li class="banner-item banner-sm">
              <div class="banner-card">

                <img src="<?= e(url('images/banner%202.jpg')) ?>" width="550" height="465" loading="lazy" alt="banner 2"
                  class="banner-img">

                <div class="banner-item-content">
                  <h3 class="banner-title">Delicious Cookies</h3>

                  <p class="banner-text">30% off Now</p>

                  <a href="<?= e(url('/menu')) ?>"><button class="btn">Order Now</button></a>
                </div>

              </div>
            </li>

            <li class="banner-item banner-sm">
              <div class="banner-card">

                <img src="<?= e(url('images/banner%203.jpg')) ?>" width="550" height="465" loading="lazy" alt="banner 3"
                  class="banner-img">

                <div class="banner-item-content">
                  <h3 class="banner-title">May Sale</h3>

                  <p class="banner-text">50% off Now</p>

                  <a href="<?= e(url('/menu')) ?>"><button class="btn">Order Now</button></a>
                </div>

              </div>
            </li>

            <li class="banner-item banner-md">
              <div class="banner-card">

                <img src="<?= e(url('images/banner%204.jpg')) ?>" width="550" height="220" loading="lazy" alt="banner 4"
                  class="banner-img">

                <div class="banner-item-content">
                  <h3 class="banner-title">Happy Worker's Day</h3>

                  <p class="banner-text">Sale up 75% on 01.05</p>

                  <a href="<?= e(url('/menu')) ?>"><button class="btn">Order Now</button></a>
                </div>

              </div>
            </li>

          </ul>

        </div>
      </section>




    </article>
  </main>