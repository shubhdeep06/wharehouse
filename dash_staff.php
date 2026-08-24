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
   STAFF ONLY
========================= */

if ($_SESSION['post'] != "Staff") {

    header("Location: login.php");
    exit();

}


/* =========================
   DATABASE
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
   STAFF INFORMATION
========================= */

$staff_name = $_SESSION['name'];
$staff_id = $_SESSION['user_id'];


/* =========================
   TOTAL PRODUCTS
========================= */

$product_sql = "SELECT COUNT(*) AS total FROM products";

$product_result = mysqli_query($conn, $product_sql);

$product_data = mysqli_fetch_assoc($product_result);

$total_products = $product_data['total'];


/* =========================
   TODAY STOCK IN
========================= */

$stockin_sql = "
SELECT COALESCE(SUM(stock_qty),0) AS total
FROM stock_in
WHERE DATE(stockin_date) = CURDATE()
";

$stockin_result = mysqli_query($conn, $stockin_sql);

$stockin_data = mysqli_fetch_assoc($stockin_result);

$today_stockin = $stockin_data['total'];


/* =========================
   TODAY STOCK OUT
========================= */

$stockout_sql = "
SELECT COALESCE(SUM(stock_qty),0) AS total
FROM stock_out
WHERE DATE(stockout_date) = CURDATE()
";

$stockout_result = mysqli_query($conn, $stockout_sql);

$stockout_data = mysqli_fetch_assoc($stockout_result);

$today_stockout = $stockout_data['total'];


/* =========================
   LOW STOCK
========================= */

$low_sql = "
SELECT COUNT(*) AS total
FROM products
WHERE quantity <= minimum_stock
";

$low_result = mysqli_query($conn, $low_sql);

$low_data = mysqli_fetch_assoc($low_result);

$low_stock = $low_data['total'];


/* =========================
   PRODUCTS
========================= */

$products_sql = "
SELECT
    barcode,
    product_name,
    quantity,
    purchase_price,
    selling_price,
    minimum_stock

FROM products

ORDER BY product_name ASC

LIMIT 10
";

$products_result = mysqli_query($conn, $products_sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Staff Dashboard</title>

    <link
        rel="stylesheet"
        href="dash_staff.css"
    >

</head>


<body>


<!-- ==================================================
     SIDEBAR
================================================== -->

<div class="sidebar">


    <!-- LOGO -->

    <div class="logo">

        <div class="logo-icon">
            📦
        </div>

        <div>

            <h2>Warehouse</h2>

            <p>Inventory System</p>

        </div>

    </div>


    <!-- MAIN -->

    <div class="menu-title">
        MAIN
    </div>


    <ul class="menu">


        <li class="active">

            <a href="dash_staff.php">

                <span class="menu-icon">▦</span>

                Dashboard

            </a>

        </li>


        <li>

            <a href="products.php">

                <span class="menu-icon">◇</span>

                Products

            </a>

        </li>


    </ul>


    <!-- INVENTORY -->

    <div class="menu-title">
        INVENTORY
    </div>


    <ul class="menu">


        <li>

            <a href="stock_in.php">

                <span class="menu-icon">↓</span>

                Stock In

            </a>

        </li>


        <li>

            <a href="stock_out.php">

                <span class="menu-icon">↑</span>

                Stock Out

            </a>

        </li>


        <li>

            <a href="damaged_stock.php">

                <span class="menu-icon">⚠</span>

                Damaged Products

            </a>

        </li>


    </ul>


    <!-- STAFF -->

    <div class="menu-title">
        STAFF
    </div>


    <ul class="menu">


        <li>

            <a href="notification.php">

                <span class="menu-icon">♧</span>

                Notifications

            </a>

        </li>


        <li>

            <a href="profile.php">

                <span class="menu-icon">♙</span>

                My Profile

            </a>

        </li>


    </ul>


    <!-- LOGOUT -->

    <div class="logout-area">

        <a href="logout.php">

            <span class="menu-icon">↪</span>

            Logout

        </a>

    </div>


</div>


<!-- ==================================================
     MAIN CONTENT
================================================== -->

<div class="main">


    <!-- TOP HEADER -->

    <header class="topbar">


        <div>

            <h1>Dashboard</h1>

            <p>Warehouse overview</p>

        </div>


        <div class="top-right">


            <!-- NOTIFICATION -->

            <a
                href="notification.php"
                class="notification"
            >

                🔔

                <?php if ($low_stock > 0) { ?>

                    <span class="notification-dot"></span>

                <?php } ?>

            </a>


            <!-- PROFILE -->

            <a
                href="profile.php"
                class="user-profile"
            >

                <div class="user-avatar">

                    <?php

                    echo strtoupper(
                        substr($staff_name, 0, 1)
                    );

                    ?>

                </div>


                <div class="user-details">

                    <strong>
                        <?php echo $staff_name; ?>
                    </strong>

                    <small>
                        Staff
                    </small>

                </div>

            </a>


        </div>


    </header>


    <!-- ==================================================
         CONTENT
    ================================================== -->

    <div class="content">


        <!-- WELCOME -->

        <section class="welcome">


            <div>

                <p class="welcome-small">
                    Welcome back 👋
                </p>


                <h2>
                    <?php echo $staff_name; ?>
                </h2>


                <p class="welcome-text">

                    Here's what's happening with your
                    warehouse today.

                </p>

            </div>


            <div class="warehouse-icon">

                🏢

            </div>


        </section>


        <!-- ==================================================
             SUMMARY CARDS
        ================================================== -->

        <section class="summary">


            <!-- PRODUCTS -->

            <div class="card">


                <div class="card-top">

                    <div class="card-icon blue">

                        📦

                    </div>


                    <span>
                        Products
                    </span>

                </div>


                <h3>
                    <?php echo $total_products; ?>
                </h3>


                <p>
                    Total products
                </p>


            </div>


            <!-- STOCK IN -->

            <div class="card">


                <div class="card-top">

                    <div class="card-icon green">

                        ↓

                    </div>


                    <span>
                        Stock In
                    </span>

                </div>


                <h3>
                    <?php echo $today_stockin; ?>
                </h3>


                <p>
                    Today's stock received
                </p>


            </div>


            <!-- STOCK OUT -->

            <div class="card">


                <div class="card-top">

                    <div class="card-icon orange">

                        ↑

                    </div>


                    <span>
                        Stock Out
                    </span>

                </div>


                <h3>
                    <?php echo $today_stockout; ?>
                </h3>


                <p>
                    Today's stock issued
                </p>


            </div>


            <!-- LOW STOCK -->

            <div class="card">


                <div class="card-top">

                    <div class="card-icon red">

                        ⚠

                    </div>


                    <span>
                        Low Stock
                    </span>

                </div>


                <h3>
                    <?php echo $low_stock; ?>
                </h3>


                <p>
                    Products need attention
                </p>


            </div>


        </section>


        <!-- ==================================================
             PRODUCTS
        ================================================== -->

        <section class="products-box">


            <div class="products-header">


                <div>

                    <h2>Products</h2>

                    <p>
                        Recently added products
                    </p>

                </div>


                <div class="search-box">

                    🔍

                    <input
                        type="text"
                        id="productSearch"
                        placeholder="Search products..."
                    >

                </div>


            </div>


            <!-- TABLE -->

            <div class="table-container">


                <table id="productTable">


                    <thead>

                        <tr>

                            <th>PRODUCT</th>

                            <th>BARCODE</th>

                            <th>PURCHASE</th>

                            <th>SELLING</th>

                            <th>QUANTITY</th>

                            <th>STATUS</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (
                        $products_result &&
                        mysqli_num_rows($products_result) > 0
                    ) {

                        while (
                            $row =
                            mysqli_fetch_assoc($products_result)
                        ) {

                    ?>


                        <tr>


                            <td>

                                <strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $row['product_name']
                                    );
                                    ?>
                                </strong>

                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $row['barcode']
                                );
                                ?>

                            </td>


                            <td>

                                ₹<?php
                                echo number_format(
                                    $row['purchase_price'],
                                    2
                                );
                                ?>

                            </td>


                            <td>

                                <strong>

                                    ₹<?php
                                    echo number_format(
                                        $row['selling_price'],
                                        2
                                    );
                                    ?>

                                </strong>

                            </td>


                            <td>

                                <?php
                                echo $row['quantity'];
                                ?>

                            </td>


                            <td>


                                <?php

                                if (
                                    $row['quantity']
                                    <=
                                    $row['minimum_stock']
                                ) {

                                ?>

                                    <span class="status low">

                                        <span></span>

                                        Low Stock

                                    </span>

                                <?php

                                } else {

                                ?>

                                    <span class="status in-stock">

                                        <span></span>

                                        In Stock

                                    </span>

                                <?php

                                }

                                ?>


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

                                No products found.

                            </td>

                        </tr>


                    <?php

                    }

                    ?>


                    </tbody>


                </table>


            </div>


        </section>


    </div>


</div>


<!-- ==================================================
     SEARCH
================================================== -->

<script>

const search =
    document.getElementById("productSearch");

const table =
    document.getElementById("productTable");

search.addEventListener("keyup", function () {

    const value =
        search.value.toLowerCase();

    const rows =
        table.querySelectorAll("tbody tr");


    rows.forEach(function (row) {

        const text =
            row.textContent.toLowerCase();

        if (text.includes(value)) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

});

</script>


</body>

</html>


<?php

mysqli_close($conn);

?>

