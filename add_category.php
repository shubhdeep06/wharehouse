<?Php
$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed");
}
if (isset($_POST['submit'])) {

    $category_name = $_POST['category_name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO categories
            (category_name, description)
            VALUES
            ('$category_name', '$description')";

    if (mysqli_query($conn, $sql)) {
        echo "<script> alert('category added')</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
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
    <title>Add Category</title>
    <link rel="stylesheet" href="add_category.css">
</head>
<body>

<div class="form-container">

    <h2>Add Category</h2>
    <form action="add_category.php" method="post">

   
        <label>Category Name</label>
        <input type="text" name="category_name"  placeholder="Enter category name">

        <label>Description</label>
        <textarea  name="description"  placeholder="Enter description"></textarea>
        <button type="submit"
        name="submit"
        >submit</button>
    </form>

</div>

</body>
</html>