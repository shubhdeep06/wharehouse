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
   DATABASE CONNECTION
========================= */

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {

    die("Connection Failed");

}


/* =========================
   SEARCH SUPPLIER
========================= */

if (isset($_POST['btn_search'])) {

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

            GROUP BY
                suppliers.supplier_id,
                suppliers.supplier_name,
                suppliers.phone,
                suppliers.email,
                suppliers.address

            ORDER BY suppliers.supplier_id ASC";

} else {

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
   RUN QUERY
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

    <link
        rel="stylesheet"
        href="suppliers.css"
    >

    <title>Supplier Management</title>

</head>


<body>


<div class="container">


    <div class="box">


       <div class="page-header">

    <div>
        <h1>Suppliers</h1>
        <p>Manage and monitor your warehouse suppliers</p>
    </div>

</div>

<div class="top">

            <!-- SEARCH -->

            <form
                action="suppliers.php"
                method="POST"
            >

                <input
                    type="text"
                    name="search_text"
                    placeholder="Search Supplier"
                >

                <button
                    type="submit"
                    name="btn_search"
                >
                    Search
                </button>

            </form>


            <!-- ADD SUPPLIER -->

            <a href="add_suplier.php">

                <button>
                    + Add Supplier
                </button>

            </a>


        </div>


        <!-- SUPPLIER TABLE -->

        <table>


            <thead>

                <tr>

                    <th>Supplier ID</th>

                    <th>Supplier Name</th>

                    <th>Phone</th>

                    <th>Email</th>

                    <th>Address</th>

                    <th>Total Product</th>

                </tr>

            </thead>


            <tbody>


            <?php

            while ($row = mysqli_fetch_assoc($result)) {

            ?>

                <tr>


                    <td>

                        <?php
                        echo $row['supplier_id'];
                        ?>

                    </td>


                    <td>

                        <?php
                        echo $row['supplier_name'];
                        ?>

                    </td>


                    <td>

                        <?php
                        echo $row['phone'];
                        ?>

                    </td>


                    <td>

                        <?php
                        echo $row['email'];
                        ?>

                    </td>


                    <td>

                        <?php
                        echo $row['address'];
                        ?>

                    </td>


                    <td>

                        <?php
                        echo $row['total_products'];
                        ?>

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