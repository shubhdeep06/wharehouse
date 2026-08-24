<?php

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


/* =========================
   DELETE CATEGORY
   ========================= */

if (isset($_POST['delete'])) {

    $category_name = $_POST['category_name'];

    $sql_delete = "DELETE FROM categories
                   WHERE category_name = '$category_name'";

    if (mysqli_query($conn, $sql_delete)) {

        echo "<script>
                alert('Category deleted successfully');
                window.location.href='delete_category.php';
              </script>";

        exit();

    } else {

        echo "Delete Error: " . mysqli_error($conn);
    }
}


/* =========================
   SEARCH CATEGORY
   ========================= */

$result = false;

if (isset($_POST['search'])) {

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

    if (!$result) {
        die("SQL Error: " . mysqli_error($conn));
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

    <title>Delete Category</title>

    <link rel="stylesheet" href="delete_category.css">

</head>

<body>

<div class="container">

    <h1>Delete Category</h1>

    <p>Search a category and delete it from the warehouse.</p>


    <!-- SEARCH FORM -->

    <form action="delete_category.php" method="post" class="search-form">

        <input
            type="text"
            name="search_text"
            placeholder="Enter category name"
            required
        >

        <button type="submit" name="search">
            Search
        </button>

    </form>


    <!-- CATEGORY TABLE -->

    <table>

        <thead>

            <tr>

                <th>ID</th>

                <th>Category Name</th>

                <th>Description</th>

                <th>Date</th>

                <th>Total Products</th>

                <th>Action</th>

            </tr>

        </thead>


       <tbody>

<?php

if ($result) {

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

    <td>

        <form
            action="delete_category.php"
            method="post"
            onsubmit="return confirm('Are you sure you want to delete this category?');"
        >

            <input
                type="hidden"
                name="category_name"
                value="<?php echo $row['category_name']; ?>"
            >

            <button
                type="submit"
                name="delete"
                class="delete-btn"
            >
                Delete
            </button>

        </form>

    </td>

</tr>

<?php

    }

}

?>

</tbody>

    </table>

</div>

</body>

</html>

