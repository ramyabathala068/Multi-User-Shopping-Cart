<?php

session_start();

include ('config.php');

$user_name = $_SESSION['name'];

if(isset($_POST['submit']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass = mysqli_real_escape_string($conn,md5($_POST['password']));
    $cpass = mysqli_real_escape_string($conn,md5($_POST['cpassword']));

    $select = mysqli_query($conn,"select * from form where email = '$email' and password = '$pass'") or die('connection failed');
    if(mysqli_num_rows($select) > 0)
    {
        $message[] = 'user already exist!..';
    }
    else
    {
        mysqli_query($conn,"insert into form(name,email,password) values('$name','$email','$pass')") or die('query failed');
        $message[] = 'registered successfully';
    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
        <h3><?php echo $user_name;?></h3>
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
        echo '<div class = "message" onclick = "this.remove(); " >'.$message.'</div>';
    }
}

?>
    <div class="form-container">
        <form method="POST">
            <h3>register now</h3>
            <input type="text" name="name" class="box" placeholder="enter username" required>
            <input type="email" name="email" class="box" placeholder="enter email" required>
            <input type="password" name="password" class="box" placeholder="enter password" required>
            <input type="password" name="cpassword" class="box" placeholder="confirm password" required>
            <input type="submit" name="submit" class="btn" value="register now">
            <p>already have an account?<a href="login.php">login form</a></p>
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