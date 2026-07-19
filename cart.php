<?php

    include('config.php');
    session_start();
    $user_id = $_SESSION['user_id'];
    if(isset($_POST['update_cart'])){
     $update_quantity = $_POST['cart_quantity'];
     $update_id = $_POST['cart_id'];
     mysqli_query($conn,"update cart set quantity = '$update_quantity' where id = '$update_id'") or die('query failed');
     $message[] = 'cart quantity updated successfully';   
    }
    if(isset($_GET['remove'])){
        $remove_id = $_GET['remove'];
        mysqli_query($conn,"delete from cart where id = '$remove_id'") or die('query failed');
        header('location:cart.php');
    }
    if(isset($_GET['delete_all'])){
        mysqli_query($conn,"delete from cart where user_id = '$user_id'") or die('query failed');
        header('location:cart.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cart</title>
    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- swiper css link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- cusom css file link -->
    <link rel="stylesheet" href="style-2.css">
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
    <a href="#">Log out</a>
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
    <div class="shopping-cart">
        <h1 class="heading">Shopping cart</h1>
        <form method="post" enctype="multipart/form-data">
            <table>
                <thead>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total price</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    <?php
                    $grand_total=0;
                    $cart_query = mysqli_query($conn,"select * from cart where user_id = '$user_id'") or die('query failed');
                    if(mysqli_num_rows($cart_query) > 0)
                    {
                        while($fetch_cart = mysqli_fetch_assoc($cart_query)){

                    ?>
                        <tr>
                        <td><?php echo $fetch_cart['name']; ?></td>
                        <td>$<?php echo $fetch_cart['price'];?>/-</td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id'];?>">
                                <input type="number" min="0" name="cart_quantity" value="<?php echo $fetch_cart['quantity'];?>">
                                <input type="submit" name="update_cart" value="update" class="optional-btn">
                            </form>
                        </td>
                        <td>$<?php echo $sub_total = number_format(($fetch_cart['price'] * $fetch_cart['quantity']),2,'.','');?>/-</td>
                        <td><a href="cart.php?remove=<?php echo $fetch_cart['id']?>" class="delete-btn" onclick="return confirm('remove item from cart?')">remove</a></td>
                        </tr>
                    <?php
                        $grand_total=$grand_total+$sub_total;
                            };
                        }
                        else
                        {
                            echo '<tr><td style="padding:20px;text-transform:capitalize;" colspan="5">no items added</td></tr>';
                        }
                    ?>
                    <tr class="table-bottom">
                        <td colspan="3">grand total</td>
                        <td>$<?php echo $grand_total;?>/-</td>
                        <td><a href="index.php?delete_all" onclick="return confirm('delete all from cart?');" class="delete-btn">delete all</a></td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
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