<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed");
}

if (isset($_POST['btn_search'])) {

    $search = $_POST['search_text'];

    $sql = "SELECT 
                categories.category_id,
                categories.category_name,
                categories.description,
                categories.created_at,
                COUNT(products.barcode) AS total_products

            FROM categories

            LEFT JOIN products
                ON categories.category_name = products.category

            WHERE categories.category_name LIKE '%$search%'

            GROUP BY 
                categories.category_id,
                categories.category_name,
                categories.description,
                categories.created_at

            ORDER BY categories.category_id ASC";
            $result = mysqli_query($conn, $sql);

} else {

    $sql = "SELECT 
                categories.category_id,
                categories.category_name,
                categories.description,
                categories.created_at,
                COUNT(products.barcode) AS total_products

            FROM categories

            LEFT JOIN products
                ON categories.category_name = products.category

            GROUP BY 
                categories.category_id,
                categories.category_name,
                categories.description,
                categories.created_at

            ORDER BY categories.category_id ASC";
            
            $result = mysqli_query($conn, $sql);
}

// $result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

mysqli_close($conn);
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category</title>
    <link rel="stylesheet" href="category.css">
</head>
<body>

<div class="container">

    <h1>Category</h1>

    <!-- TOP BAR -->
    <div class="top-bar">
        <form action="category.php" method="post">

        <!-- SEARCH CENTER -->
        <input type="text" 
        placeholder="Search category..."   name="search_text"    class="search-box">
        <button type="submit" name="btn_search">search</button>
                </form>

        <!-- BUTTONS RIGHT -->
        <div class="btn-group">
           <a href="add_category.php">
              <button  class="add-btn" >+ Add Category</button>
           </a>
           <a href="delete_category.php">
            <button class="delete-btn">Delete</button>
            </a>
        </div>
        
    </div>

    <!-- TABLE (NO DELETE HERE) -->
   <table>

    <thead>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Description</th>
            <th>Date</th>
            <th>Total Product</th>
        </tr>
    </thead>

    <tbody>

    <?php

    while ($row = mysqli_fetch_assoc($result)) {

    ?>

        <tr>

            <td>
                <?php echo $row['category_id']; ?>
            </td>

            <td>
                <?php echo $row['category_name']; ?>
            </td>

            <td>
                <?php echo $row['description']; ?>
            </td>

            <td>
                <?php echo $row['created_at']; ?>
            </td>

            <td>
                <?php echo $row['total_products']; ?>
            </td>

        </tr>

    <?php

    }

    ?>

    </tbody>

</table>


</div>

</body>
</html>