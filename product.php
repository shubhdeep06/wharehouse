
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","login");

if(!$conn){
    die("Connection Failed");
}

$row = [];

if(isset($_POST['btn_search'])){

    $search = $_POST['search'];

    $sql = "SELECT *
            FROM products
            WHERE barcode='$search'
            OR product_name LIKE '%$search%'
            LIMIT 1";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        $row = mysqli_fetch_assoc($result);

    }else{

        echo "<script>alert('Product Not Found');</script>";

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Products</title>

<link rel="stylesheet" href="product.css">

</head>
<body>

<div class="container">

<h1>Products</h1>

<!---------------- SEARCH ---------------->

<form method="POST">

<div class="search">

<input
type="text"
name="search"
placeholder="Search by Barcode or Product Name"
required>

<button
type="submit"
name="btn_search">
Search
</button>

</div>

</form>

<!------------- PRODUCT DETAILS ------------->

<?php if(isset($row['barcode'])){ ?>

<div class="product-card">

<div class="image">

<img src="images/<?php echo $row['image']; ?>">

</div>

<div class="details">

<h2><?php echo $row['product_name']; ?></h2>

<p><b>Barcode :</b> <?php echo $row['barcode']; ?></p>

<p><b>Category :</b> <?php echo $row['category']; ?></p>

<p><b>Supplier :</b> <?php echo $row['supplier']; ?></p>

<p><b>Purchase Price :</b> ₹<?php echo $row['purchase_price']; ?></p>

<p><b>Selling Price :</b> ₹<?php echo $row['selling_price']; ?></p>

<p><b>Quantity :</b> <?php echo $row['quantity']; ?></p>

<p><b>Minimum Stock :</b> <?php echo $row['minimum_stock']; ?></p>

<p><b>Description :</b> <?php echo $row['description']; ?></p>

</div>

</div>

<?php } ?>

<!------------- OPERATIONS ------------->

<h2 class="title">Product Operations</h2>

<div class="operations">

<a href="add_product.php" class="box">

<div class="icon">➕</div>

<h3>Add Product</h3>

</a>

<a href="edit.php" class="box">

<div class="icon">✏️</div>

<h3>Edit Product</h3>

</a>

<a href="changemrp.php" class="box">

<div class="icon">💰</div>

<h3>Change MRP</h3>

</a>

<a href="delete.php" class="box">

<div class="icon">🗑️</div>

<h3>Delete Product</h3>

</a>

<a href="damege.php" class="box">

<div class="icon">⚠️</div>

<h3>Damaged Product</h3>

</a>

</div>

</div>

</body>
</html>