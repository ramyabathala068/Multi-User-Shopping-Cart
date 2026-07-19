<?php
    include('connect.php');
    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $password=$_POST['password'];
        $query=mysqli_query($conn,"Insert into form1(name,email,password)Values('$name','$email','$password')");
        if($query){
            echo "<script>alert(data inserted successfully)</script>";
        }
        else{
            echo "<script>alert(error)</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form  action="connect.php" method="POST">
            <h3>register now</h3>
            <input type="text" name="name" class="box" placeholder="enter username" required>
            <input type="email" name="email" class="box" placeholder="enter email" required>
            <input type="password" name="password" class="box" placeholder="enter password" required>
            <input type="password" name="cpassword" class="box" placeholder="confirm password" required>
            <a href="home.html"><button>REGISTER NOW</button></a>
            <p>already have an account?<a href="login.php">login form</a></p>
        </form>
    </body>
</html>