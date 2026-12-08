<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CauVang Bakery - Best Bakery In Town!</title>

    <!--
        favicon
    -->

    <link rel="shortcut icon" href="./image/favicon.svg" type="image:svg+xml">
    <!--
        -CSS link
    -->
    <link rel="stylesheet" href="./public/frontend/Bakery.css">
    <!--
        gg fonts
    -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Rubik:wght@400;500;600;700&family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <!--
        preload img
    -->
    <link rel="preload" as="image" href="./image/hero background 2.jpg" media="min-width(768px)">

        <!-- Latest compiled and minified CSS 
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">  -->

      <!-- jQuery library -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

      <!-- Popper JS -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

      <!-- Latest compiled JavaScript -->
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</head>

<body>

<!-- Header -->

    <header class="header " data-header>
        <div class="container">
    
          <h1>
            <a href="index.php?quanly=home" class="logo">CauVang Bakery<span class="span">.</span></a>
          </h1>
    
          <nav class="navbar " data-navbar>
            <ul class="navbar-list">


              <li class="nav-item">
                <a href="index.php?quanly=home" class="navbar-link" data-nav-link>Home</a>
              </li>
    
              <li class="nav-item">
                <a href="index.php?quanly=home#about" class="navbar-link" data-nav-link>About Us</a>
              </li>
    
              <li class="nav-item">
                <a href="index.php?quanly=menu" class="navbar-link" data-nav-link>Menu</a>
              </li>
    
              <!-- <li class="nav-item">
                <a href="index.php?quanly=home#banner" class="navbar-link" data-nav-link>News</a>
              </li> -->
    
              <li class="nav-item">
                <a href="index.php?quanly=feedback" class="navbar-link" data-nav-link>Contract Us</a>
              </li>

              <?php
                if(isset($_SESSION['name'])&&($_SESSION['name']!="")){
                  echo '<li class="nav-item">
                          <a href="index.php?quanly=userinfo" class="navbar-link" data-nav-link>'.$_SESSION['name'].'</a>
                        </li>
                        <li class="nav-item">
                          <a href="index.php?quanly=logout" class="navbar-link" data-nav-link>Logout</a>
                        </li>';
                }else{
                  
                
              
              ?>
              
              <li class="nav-item">
                <a href="index.php?quanly=prelogin" class="navbar-link" data-nav-link>Login</a>
              </li>
              <?php } ?>

              <!-- <li class="nav-item">
                <a href="index.php?quanly=home" class="navbar-link" data-nav-link>Contract Us</a>
              </li>
     -->
            </ul>
          </nav>

                  <?php
                $cart = [];
              if(isset($_COOKIE['cart'])) {
                $json = $_COOKIE['cart'];
                $cart = json_decode($json, true);
              }
              $count = 0;
              foreach ($cart as $item) {
                $count += $item['num'];
              }
              ?>

          <div class="header-btn-group">
            <!-- <button class="search-btn" aria-label="Search" data-search-btn>
              <ion-icon name="search-outline"></ion-icon>
            </button>
     -->
            <a href="index.php?quanly=cart"><button class="btn btn-hover">Your Cart <span class="w3-badge"><?=$count?></span></button></a>
    
            <button class="nav-toggle-btn" aria-label="Toggle Menu" data-menu-toggle-btn>
              <span class="line top"></span>
              <span class="line middle"></span>
              <span class="line bottom"></span>
            </button>
          </div>
    
        </div>
    </header>

        
<!-- Thanh tìm kiếm -->

  <div class="search-container " data-search-container>

    <div class="search-box">
      <input type="search" name="search" aria-label="Search here" placeholder="Type To Search..."
        class="search-input">

      <button class="search-submit" aria-label="Submit search" data-search-submit-btn>
        <ion-icon name="search-outline"></ion-icon>
      </button>
    </div>

    <button class="search-close-btn" aria-label="Cancel search" data-search-close-btn></button>

  </div>
