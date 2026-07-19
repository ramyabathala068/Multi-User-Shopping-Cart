<?php
    include('config.php');
    session_start();
    $user_id = $_SESSION['user_id'];

    if(!isset($user_id))
    {
        header('location:login.php');
    }
    if(isset($_POST['add_to_cart'])){
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_POST['product_image'];
        $product_quantity = $_POST['product_quantity'];

        $select_cart = mysqli_query($conn,"select * from cart where name = '$product_name' and user_id = '$user_id'") or die('query failed');

        if(mysqli_num_rows($select_cart) > 0)
        {
            $message[] = 'product already added to the cart';
        }
        else
        {
            mysqli_query($conn,"insert into cart(user_id,name,price,image,quantity) values('$user_id','$product_name','$product_price','$product_image','$product_quantity')") or die('query failed');
            $message[] = 'product added to the cart';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>featured products</title>
     <!-- font awesome cdn link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- swiper css link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- cusom css file link -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_2.css">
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

<?php
if(isset($message))
{
    foreach($message as $message)
    {
        echo '<div class = message >'.$message.'</div>';
    }
}
?>

<div class="container">

    <div class="user-profile">

        <?php
            $select_user = mysqli_query($conn,"select * from form where id = '$user_id'") or die('query failed');
            if(mysqli_num_rows($select_user) > 0)
            {
                $fetch_user = mysqli_fetch_assoc($select_user);
            };
        ?>
        <h3>You are logined as</h3>
        <p>
            Username : <span><?php echo $fetch_user['name']; ?></span>
        </p>
        <p>
            Email : <span><?php echo $fetch_user['email']; ?></span>
        </p>
    </div>
    <div class="products">
        <h1 class="heading">Featured Products</h1>
        <div class="box-container">
        <?php
            $select_product = mysqli_query($conn,"select * from product") or die('query failed');
            if(mysqli_num_rows($select_product) > 0)
            {
                while($fetch_product = mysqli_fetch_assoc($select_product)){

                
        ?>
            <form method="POST" class="box" enctype="multipart/form-data">
                <div class="image"><?php echo '<img src="data:image;base64,'.base64_encode($fetch_product['image']).'" alt="">';?></div><br/>
                <div class="name"><?php echo $fetch_product['name']; ?></div><br/>
                <div class="price">$<?php echo $fetch_product['price']; ?>/-</div>
                <div class="number"><input type="number" min="1" name="product_quantity" value="1" ></div>
                <input type="hidden" name="product_image" value="<?php echo '<img src="data:image;base64,'.base64_encode($fetch_product['image']).'"';?> ">
                <input type="hidden" name="product_name" value="<?php echo $fetch_product['name'];?>">
                <input type="hidden" name="product_price" value="<?php echo $fetch_product['price'];?>">
                <input type="submit" name="add_to_cart" class="btn" value="Add to cart">
            </form>
        <?php
            }
        }
        
        ?>
        </div>
    </div>
     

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