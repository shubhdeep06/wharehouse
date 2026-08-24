<?php

$conn = mysqli_connect("localhost","root","","login");

if(!$conn){
    die("Connection Failed");
}

$row = [];
$message = "";

/* ================= SEARCH PRODUCT ================= */

if(isset($_POST['search'])){

    $search = $_POST['search_text'];

    $sql = "SELECT
                product_name,
                barcode,
                category,
                supplier,
                purchase_price,
                selling_price,
                quantity,
                minimum_stock,
                description,
                image
            FROM products
            WHERE barcode='$search'
            OR product_name LIKE '%$search%'
            ";
            // -- LIMIT 1   

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        $row = mysqli_fetch_assoc($result);

    }else{

        echo "<script>alert('Product Not Found');</script>";

    }
}

/* ================= UPDATE PRODUCT ================= */

if(isset($_POST['update'])){

    $barcode = $_POST['barcode'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $supplier = $_POST['supplier'];
    $purchase_price = $_POST['purchase_price'];
    $selling_price = $_POST['selling_price'];
    $minimum_stock = $_POST['minimum_stock'];
    $description = $_POST['description'];

    /* Image Upload */

    if($_FILES['image']['name']!=""){

        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp,"images/".$image);

        $update = "UPDATE products
        SET
        product_name='$product_name',
        category='$category',
        supplier='$supplier',
        purchase_price='$purchase_price',
        selling_price='$selling_price',
        minimum_stock='$minimum_stock',
        description='$description',
        image='$image'
        WHERE barcode='$barcode'";

    }else{

        $update = "UPDATE products
        SET
        product_name='$product_name',
        category='$category',
        supplier='$supplier',
        purchase_price='$purchase_price',
        selling_price='$selling_price',
        minimum_stock='$minimum_stock',
        description='$description'
        WHERE barcode='$barcode'";

    }

    if(mysqli_query($conn,$update)){

        $message = "✅ Product Updated Successfully";

        $get = mysqli_query($conn,"
        SELECT
        product_name,
        barcode,
        category,
        supplier,
        purchase_price,
        selling_price,
        quantity,
        minimum_stock,
        description,
        image
        FROM products
        WHERE barcode='$barcode'");

        $row = mysqli_fetch_assoc($get);

    }else{

        echo mysqli_error($conn);

    }

}

?>
<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <link rel="stylesheet" href="edit_product.css">
</head>
<body>

<!-- Search Product -->

<form action="" method="POST">

    <div class="search-box">

        <input
            type="text"
            name="search_text"
            placeholder="Search by Barcode or Product Name"
            required>

        <button
            type="submit"
            name="search">
            Search
        </button>

    </div>

</form>

<!-- Success Message -->

<?php
if($message!=""){
?>

<div class="success">
    <?php echo $message; ?>
</div>

<?php
}
?>

<!-- Product Details -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="edit.css">
  <title>Document</title>
</head>
<body>
  <?php if(isset($row['barcode'])){ ?>

<div class="product-card">

    <!-- Image -->

    <div class="product-image">

        <img
        src="images/<?php echo $row['image']; ?>">

    </div>

    <!-- Form -->

    <div class="product-details">

<form
action=""
method="POST"
enctype="multipart/form-data">

<h2>Edit Product</h2>

<input
type="hidden"
name="barcode"
value="<?php echo $row['barcode']; ?>">

<label>Product Name</label>

<input
type="text"
name="product_name"
value="<?php echo $row['product_name']; ?>"
required>

<label>Barcode</label>

<input
type="text"
value="<?php echo $row['barcode']; ?>"
readonly>

<label>Category</label>

<input
type="text"
name="category"
value="<?php echo $row['category']; ?>"
required>

<label>Supplier</label>

<input
type="text"
name="supplier"
value="<?php echo $row['supplier']; ?>"
required>

<label>Purchase Price</label>

<input
type="number"
name="purchase_price"
step="0.01"
value="<?php echo $row['purchase_price']; ?>"
required>

<label>Selling Price</label>

<input
type="number"
name="selling_price"
step="0.01"
value="<?php echo $row['selling_price']; ?>"
required>

<label>Quantity</label>

<input
type="number"
value="<?php echo $row['quantity']; ?>"
readonly>

<label>Minimum Stock</label>

<input
type="number"
name="minimum_stock"
value="<?php echo $row['minimum_stock']; ?>"
required>

<label>Description</label>

<textarea
name="description"
rows="4"><?php echo $row['description']; ?></textarea>

<label>Current Image</label>

<img
class="preview"
src="images/<?php echo $row['image']; ?>">

<label>Choose New Image</label>

<input
type="file"
name="image">

<button
type="submit"
name="update">

Update Product

</button>

</form>

    </div>

</div>

<?php } ?>

</body>
</html>
  
</body>
</html>