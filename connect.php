<?php
    $name=$_POST["name"];
    $email=$_POST["email"];
    $password=$_POST["password"];
    $cpassword=$_POST["cpassword"];
    $conn=new mysqli('localhost','root','','restuarant_db');
    if($conn->connect_errno){
        die('Connection failed:'.$conn->connect_error);
    }
    else{
        $stmt=$conn->prepare("insert into form1(name,email,password)values('$name','$email','$password')");
        $stmt->bind_param("ssss",$name,$email,$password,$cpassword);
        $stmt->execute();
        echo "registration Sucessfully...";
        $stmt->close();
        $conn->close();
    }
?>