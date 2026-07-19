<?php
include('config.php');
if(isset($_POST['add_product'])){
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $p_image = $_FILES['p_image']['name'];
    $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
    

    $inser_query = mysqli_query($conn,"insert into product(name,price,image) values('$p_name','$p_price','$p_image'") or die('query failed');
    if($inser_query)
    {
        move_uploaded_file($p_image_tmp_name,'');
        $message[] = 'product added successfully';
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add products</title>
</head>
<body>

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
        <section>
            <form action="" method="post" class="add_product" enctype="multipart/form-data">
                <h3>add a new product</h3>
                <input type="text" name="p_name" placeholder="enter the name" class="box" required>
                <input type="number" name="p_price" min="0" placeholder="enter the price" class="box" required>
                <input type="file" name="p_image" accept="image/png,imagee/jpg,image/jpeg" class="box" required>
                <input type="submit" name="add_product" value="add the product" class="btn">
            </form>
        </section>
    </div>
</body>
</html>