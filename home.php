<?php

    include('config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Home</title>

    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- swiper css link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- cusom css file link -->
    <link rel="stylesheet" href="style-1.css">
</head>
<body>
 
    <!-- header section starts -->
    <header class="header">

        <a href="home.php" class="logo"> <i class="fas fa-store"></i> FlipZon </a>

        <form action="" class="search-form">
            <input type="search" id="search-box" placeholder="search here">
            <label for="search-box" class="fas fa-search"></label>
        </form>

        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="search-btn" class="fas fa-search"></div>
            <a href="login.php" class="fas fa-user"></a>
            <a href="#" class="fas fa-heart"></a>
            <a href="cart.php" class="fas fa-shopping-cart"></a>
            <a href="login.php" class="btn">log out</a>
        </div>
    </header>

    <!-- header section ends -->

    <!-- side-bar section starts -->

   <div class="side-bar">

        <div id="close-side-bar" class="fas fa-times"></div>

        <div class="user">
            <img src="user.jpeg" alt="user" height="150px" width="150px">
            <h3>Tinku</h3>
            <a href="login.php">Log out</a>
        </div>

        <nav class="navbar">
            <a href="home.php"> <i class="fas fa-angle-right"></i>Home</a>
            <a href="about.html"> <i class="fas fa-angle-right"></i>About</a>
            <a href="index.php"> <i class="fas fa-angle-right"></i>Products</a>
            <a href="contact.html"> <i class="fas fa-angle-right"></i>Contact</a>
            <a href="login.php"> <i class="fas fa-angle-right"></i>Login</a>
            <a href="register.php"> <i class="fas fa-angle-right"></i>Register</a>
            <a href="cart.php"> <i class="fas fa-angle-right"></i>Cart</a>
        </nav>
   </div>

    <!-- side-bar section ends -->

   <!-- home section starts -->

    <section class="home">

        <div class="swiper home-slider">

            <div class="swiper-wrapper">

            <div class="swiper-slide slide">
                <div class="image">
                    <img src="home_laptop.jpeg" alt="">
                </div>
                <div class="content">
                    <span>upto 50% off</span>
                    <h3>Laptops</h3>
                    <a href="#" class="btn">Shop now</a>
                </div>
            </div>

            <div class="swiper-slide slide">
               <div class="image">
                <img src="home_phone.jpeg" alt="">
               </div>
                <div class="content">
                    <span>upto 30% off</span>
                    <h3>Smartphones</h3>
                    <a href="#" class="btn">Shop now</a>
                </div>
            </div>

            <div class="swiper-slide slide">
                <div class="image">
                    <img src="home_shoes.jpeg" alt="">
                </div>
                <div class="content">
                    <span>upto 35% off</span>
                    <h3>Shoes</h3>
                    <a href="#" class="btn">Shop now</a>
                </div>
            </div>

            <div class="swiper-slide slide">
                <div class="image">
                    <img src="home_watch.jpeg" alt="">
                </div>
                <div class="content">
                    <span>upto 35% off</span>
                    <h3>Watches</h3>
                    <a href="#" class="btn">Shop now</a>
                </div>
            </div>

           </div>

           <div class="swiper-button-next"></div>
           <div class="swiper-button-prev"></div>

        </div>

    </section>

   <!-- home section ends -->

   <!-- banner section starts -->

    <section class="banner">

        <div class="box-container">

            <a href="#" class="box">
                <div class="image">
                    <img src="banner-1.jpeg" alt="">
                </div>
                <div class="content">
                    <span>special offer</span>
                    <h3>upto 50% off</h3>
                </div>

            </a>

            <a href="#" class="box">
                <div class="image">
                    <img src="banner-2.jpeg" alt="">
                </div>
                <div class="content">
                    <span>special offer</span>
                    <h3>upto 50% off</h3>
                </div>

            </a>

            <a href="#" class="box">
                <div class="image">
                    <img src="banner-3.jpeg" alt="">
                </div>
                <div class="content">
                    <span>special offer</span>
                    <h3>upto 50% off</h3>
                </div>

            </a>

        </div>

    </section>

   <!-- banner section ends -->

   <!-- arrival section starts-->
<section class="arrivals">
    <h1 class="heading"> new <span>arrivals</span></h1>
    <div class="box-container">
       <div class="box">
          <div class="image">
             <img src="arrival-1.jpeg" class="main-img" alt="">
             <img src="arrival-1.jpeg" class="hover-img" alt="">
          </div>
          <div class="content">
            <h3>lenovo laptop</h3>
            <div class="price">$249.99<span>$399.99</span></div>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>  
          </div>
        </div>
        <div class="box">
            <div class="image">
               <img src="arrival-2.jpeg" class="main-img" alt="">
               <img src="arrival-2.jpeg" class="hover-img" alt="">
            </div>
            <div class="content">
              <h3>watch</h3>
              <div class="price">$249.99<span>$399.99</span></div>
              <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
              </div>  
            </div>
        </div>
        <div class="box">
            <div class="image">
               <img src="arrival-3.jpeg" class="main-img" alt="">
               <img src="arrival-3.jpeg" class="hover-img" alt="">
            </div>
            <div class="content">
              <h3>new smart phone</h3>
              <div class="price">$249.99<span>$399.99</span></div>
              <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
              </div>  
            </div>
        </div>
        <div class="box">
            <div class="image">
               <img src="arrival-4.jpeg" class="main-img" alt="">
               <img src="arrival-4.jpeg" class="hover-img" alt="">
            </div>
            <div class="content">
              <h3>Books</h3>
              <div class="price">$249.99<span>$399.99</span></div>
              <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
              </div>  
            </div>
        </div>
        <div class="box">
            <div class="image">
               <img src="arrival-5.jpeg" class="main-img" alt="">
               <img src="arrival-5.jpeg" class="hover-img" alt="">
            </div>
            <div class="content">
              <h3>Heels</h3>
              <div class="price">$249.99<span>$399.99</span></div>
              <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
              </div>  
            </div>
        </div>
        <div class="box">
            <div class="image">
               <img src="arrival-6.jpeg" class="main-img" alt="">
               <img src="arrival-6.jpeg" class="hover-img" alt="">
            </div>
            <div class="content">
              <h3>headphones</h3>
              <div class="price">$249.99<span>$399.99</span></div>
              <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
              </div>  
            </div>
        </div>
    </div>
</section>

    <!-- arrival section ends-->














   <!-- footer section starts -->

   <section class="quick-links">
	<a href="home.php" class="logo"><i class="fas fa-store"></i>FlipZon</a>
	<div class="links">
		<a href="home.php">home</a>
		<a href="about.html">about</a>
		<a href="index.php">products</a>
		<a href="contact.html">contact</a>
		<a href="login.php">login</a>
		<a href="register.php">register</a>
		<a href="cart.php">cart</a>
	</div>
	<div class="share">
		<a href="#" class="fab fa-facebook-f"></a>
		<a href="#" class="fab fa-twitter"></a>
		<a href="#" class="fab fa-instagram"></a>
		<a href="#" class="fab fa-linkedin"></a>
	</div>
</section>
<section class="credit">
	<p>Created by<span> Hithara </span> | All Rights Reserved! </p>
	<img src="card_image.jpeg" alt="img">
</section>

   <!-- footer section ends -->








   <!-- swiper js link -->
   <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

   <!-- custom js file link  -->
   <script src="script.js"></script>
</body>
</html>
