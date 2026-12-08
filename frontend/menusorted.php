<?php 

    include "dbhelper.php";
    require_once('utility.php');
?>

<section class="section section-divider white food-menu" id="food-menu">

        <div class="container">
        <?php
            $sql          = "select product.id, product.title, product.price, product.thumbnail, product.discount, category.name from product INNER join category on category.id = product.category_id where product.category_id ='$_GET[id]' ";
            $productCate = executeSingleResult($sql);
            // $productCate lọc theo category
        ?>

          <p class="section-subtitle">Menu</p>

          <h2 class="h2 section-title">
            <span class="span"><?php echo $productCate['name'] ?> Category</span>
          </h2>
          <ul class="fiter-list">
          <?php
            $sqlcat          = 'select * from category';
            $categoryList = executeResult($sqlcat);
            foreach ($categoryList as $item){
              echo'<li>
              <a href="index.php?quanly=menusorted&id='.$item['id'].'"> <button class="filter-btn">  '.$item['name'].' </button> </a>
              </li>';
            }


            ?>

          </ul>

          <ul class="food-menu-list">

          <!-- <li>
            <button class="filter-btn ">All</button>
            </li>

            <li>
            <button class="filter-btn">Choux</button>
            </li>

            <li>
            <button class="filter-btn">Eclair</button>
            </li>

            <li>
            <button class="filter-btn">Tart</button>
            </li>

            <li>
            <button class="filter-btn">Drinks</button>
            </li> -->

            <?php
            $sql          = "select product.id, product.title, product.price, product.thumbnail, product.discount, category.name from product INNER join category on category.id = product.category_id where product.category_id ='$_GET[id]' ";
            $productList = executeResult($sql);

            ?>

            <?php
            foreach ($productList as $item) {
                echo '<li>
                <div class="food-menu-card">
  
                  <div class="card-banner">
                    <img src="'.$item['thumbnail'].'" width="300" height="300" loading="lazy"
                       class="w-100">


                  </div>
  
                  <div class="wrapper">
                    <p class="category">'.$item['name'].'</p>
  
                    <div class="rating-wrapper">
                      <ion-icon name="star"></ion-icon>
                      <ion-icon name="star"></ion-icon>
                      <ion-icon name="star"></ion-icon>
                      <ion-icon name="star"></ion-icon>
                      <ion-icon name="star"></ion-icon>
                    </div>
                  </div>
  
                  <a href="" ><h3 class="h3 card-title">'.$item['title'].'</h3></a>
  
                  <div class="price-wrapper">
  
                    <p class="price-text">Price:</p>
  
                    <data class="price"> '.number_format($item['discount'],0,',','.').' </data>
  
                    <del class="del" > '.number_format($item['price'],0,',','.').' </del> <br>

                    <a href="index.php?quanly=product&id= '.$item['id'].'">   <button class="detail-btn ">Detail</button>  </a>
  
                  </div>
  
                </div>
              </li>';

            }
            ?>
            
          </ul>


    </div>
</section>