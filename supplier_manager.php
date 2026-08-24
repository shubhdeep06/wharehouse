<?php

session_start();


/* =========================
   CHECK LOGIN
========================= */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


/* =========================
   CHECK MANAGER
========================= */

if ($_SESSION['post'] != "Manager") {

    header("Location: login.php");
    exit();

}


/* =========================
   DATABASE CONNECTION
========================= */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "login"
);

if (!$conn) {

    die("Connection Failed: " . mysqli_connect_error());

}


/* =========================
   SEARCH SUPPLIER
========================= */

if (isset($_POST['search'])) {

    $search = $_POST['search_text'];

    $sql = "SELECT
                suppliers.supplier_id,
                suppliers.supplier_name,
                suppliers.phone,
                suppliers.email,
                suppliers.address,
                COUNT(products.barcode) AS total_products

            FROM suppliers

            LEFT JOIN products
            ON suppliers.supplier_name = products.supplier

            WHERE suppliers.supplier_name LIKE '%$search%'
               OR suppliers.phone LIKE '%$search%'
               OR suppliers.email LIKE '%$search%'

            GROUP BY
                suppliers.supplier_id,
                suppliers.supplier_name,
                suppliers.phone,
                suppliers.email,
                suppliers.address

            ORDER BY suppliers.supplier_id ASC";

} else {

    /* =========================
       SHOW ALL SUPPLIERS
    ========================= */

    $sql = "SELECT
                suppliers.supplier_id,
                suppliers.supplier_name,
                suppliers.phone,
                suppliers.email,
                suppliers.address,
                COUNT(products.barcode) AS total_products

            FROM suppliers

            LEFT JOIN products
            ON suppliers.supplier_name = products.supplier

            GROUP BY
                suppliers.supplier_id,
                suppliers.supplier_name,
                suppliers.phone,
                suppliers.email,
                suppliers.address

            ORDER BY suppliers.supplier_id ASC";

}


/* =========================
   EXECUTE QUERY
========================= */

$result = mysqli_query($conn, $sql);

if (!$result) {

    die("SQL Error: " . mysqli_error($conn));

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Supplier Management</title>

    <link
        rel="stylesheet"
        href="supplier_manager.css"
    >

</head>


<body>


<div class="container">


    <!-- =========================
         HEADER
    ========================= -->

    <div class="header">

        <div>

            <h1>Supplier Management</h1>

            <p>
                View warehouse supplier information
            </p>

        </div>


        <a
            href="dash_manager.php"
            class="back-btn"
        >

            ← Back to Dashboard

        </a>

    </div>


    <!-- =========================
         MANAGER ACCESS MESSAGE
    ========================= -->

    <div class="info-box">

        <span>👁️</span>

        <div>

            <strong>View Only Access</strong>

            <p>
                As a Manager, you can view supplier information
                but cannot add, edit or delete suppliers.
            </p>

        </div>

    </div>


    <!-- =========================
         SEARCH
    ========================= -->

    <form
        action="supplier_manager.php"
        method="POST"
        class="search-form"
    >

        <input
            type="text"
            name="search_text"
            placeholder="Search supplier by name, phone or email..."
            required
        >

        <button
            type="submit"
            name="search"
        >

            Search

        </button>

    </form>


    <!-- =========================
         SUPPLIER TABLE
    ========================= -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Supplier ID</th>

                    <th>Supplier Name</th>

                    <th>Phone</th>

                    <th>Email</th>

                    <th>Address</th>

                    <th>Total Products</th>

                </tr>

            </thead>


            <tbody>


            <?php

            if (mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_assoc($result)) {

            ?>

                <tr>


                    <!-- SUPPLIER ID -->

                    <td>

                        <?php
                        echo $row['supplier_id'];
                        ?>

                    </td>


                    <!-- SUPPLIER NAME -->

                    <td>

                        <strong>
                            <?php
                            echo $row['supplier_name'];
                            ?>
                        </strong>

                    </td>


                    <!-- PHONE -->

                    <td>

                        <?php
                        echo $row['phone'];
                        ?>

                    </td>


                    <!-- EMAIL -->

                    <td>

                        <?php
                        echo $row['email'];
                        ?>

                    </td>


                    <!-- ADDRESS -->

                    <td>

                        <?php
                        echo $row['address'];
                        ?>

                    </td>


                    <!-- TOTAL PRODUCTS -->

                    <td>

                        <span class="product-count">

                            <?php
                            echo $row['total_products'];
                            ?>

                        </span>

                    </td>


                </tr>


            <?php

                }

            } else {

            ?>


                <tr>

                    <td
                        colspan="6"
                        class="no-data"
                    >

                        No suppliers found

                    </td>

                </tr>


            <?php

            }

            ?>


            </tbody>

        </table>

    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>