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

if (!isset($_SESSION['post']) || $_SESSION['post'] != "Manager") {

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
   SESSION DATA
========================= */

$user_name = $_SESSION['name'];
$user_post = $_SESSION['post'];


/* =========================
   DASHBOARD COUNTS
========================= */


/* Total Products */

$product_sql = "SELECT COUNT(*) AS total FROM products";

$product_result = mysqli_query($conn, $product_sql);

$product_data = mysqli_fetch_assoc($product_result);

$total_products = $product_data['total'];


/* Total Categories */

$category_sql = "SELECT COUNT(*) AS total FROM categories";

$category_result = mysqli_query($conn, $category_sql);

$category_data = mysqli_fetch_assoc($category_result);

$total_categories = $category_data['total'];


/* Total Suppliers */

$supplier_sql = "SELECT COUNT(*) AS total FROM suppliers";

$supplier_result = mysqli_query($conn, $supplier_sql);

$supplier_data = mysqli_fetch_assoc($supplier_result);

$total_suppliers = $supplier_data['total'];


/* Total Employees */

$user_sql = "SELECT COUNT(*) AS total FROM users";

$user_result = mysqli_query($conn, $user_sql);

$user_data = mysqli_fetch_assoc($user_result);

$total_users = $user_data['total'];


/* =========================
   RECENT PRODUCTS
========================= */

$product_list_sql = "

SELECT
    product_name,
    barcode,
    category,
    supplier,
    purchase_price,
    selling_price,
    quantity,
    minimum_stock,
    image,
    created_at

FROM products

ORDER BY created_at DESC

LIMIT 8

";


$product_list_result = mysqli_query(
    $conn,
    $product_list_sql
);


/* CHECK PRODUCT QUERY */

if (!$product_list_result) {

    die(
        "Product Query Error: " .
        mysqli_error($conn)
    );

}




/* =========================
   PRODUCT STATUS
========================= */

function getStatus($quantity, $minimum_stock)
{

    if ($quantity <= $minimum_stock) {

        return "Low Stock";

    }

    return "In Stock";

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

    <title>Manager Dashboard</title>

    <link
        rel="stylesheet"
        href=" dash_manager.css"
    >

    <!-- Lucide Icons -->

    <script src="https://unpkg.com/lucide@latest"></script>

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar">


    <!-- LOGO -->

    <div class="logo-area">

        <div class="logo-icon">

            <i data-lucide="box"></i>

        </div>

        <div>

            <h2>Warehouse</h2>

            <span>Inventory System</span>

        </div>

    </div>


    <!-- MAIN -->

    <div class="menu-title">

        MAIN

    </div>


    <a
        href="dash_manager.php"
        class="menu-item active"
    >

        <i data-lucide="layout-dashboard"></i>

        <span>Dashboard</span>

    </a>


    <a
        href="product.php"
        class="menu-item"
    >

        <i data-lucide="package"></i>

        <span>Products</span>

    </a>


    <a
        href="category.php"
        class="menu-item"
    >

        <i data-lucide="folder"></i>

        <span>Categories</span>

    </a>


    <a
        href="supplier_manager.php"
        class="menu-item"
    >

        <i data-lucide="truck"></i>

        <span>Suppliers</span>

    </a>


    <!-- INVENTORY -->

    <div class="menu-title">

        INVENTORY

    </div>


    <a
        href="stock_in.php"
        class="menu-item"
    >

        <i data-lucide="arrow-down-to-line"></i>

        <span>Stock In</span>

    </a>


    <a
        href="stock_out.php"
        class="menu-item"
    >

        <i data-lucide="arrow-up-to-line"></i>

        <span>Stock Out</span>

    </a>


    <a
        href="damege.php"
        class="menu-item"
    >

        <i data-lucide="triangle-alert"></i>

        <span>Damaged Products</span>

    </a>


    <!-- MANAGEMENT -->

    <div class="menu-title">

        MANAGEMENT

    </div>


    <a
        href="report.php"
        class="menu-item"
    >

        <i data-lucide="bar-chart-3"></i>

        <span>Reports</span>

    </a>


    <a
        href="setting.php"
        class="menu-item"
    >

        <i data-lucide="settings"></i>

        <span>Settings</span>

    </a>


    <!-- LOGOUT -->

    <a
        href="logout.php"
        class="menu-item logout-menu"
    >

        <i data-lucide="log-out"></i>

        <span>Logout</span>

    </a>


</aside>



<!-- =========================
     MAIN CONTENT
========================= -->

<main class="main-content">


    <!-- =========================
         TOP NAVBAR
    ========================= -->

    <header class="topbar">


        <div class="page-title">

            <h1>Dashboard</h1>

            <p>Warehouse overview</p>

        </div>


        <div class="top-right">


            <!-- NOTIFICATION -->

            <a
                href="notification.php"
                class="notification-btn"
            >

                <i data-lucide="bell"></i>

                <span class="notification-dot"></span>

            </a>


            <!-- USER -->

            <div class="user-info">


                <div class="user-avatar">
                  <a href="profile.php">
                    <?php

                    echo strtoupper(
                        substr($user_name, 0, 1)
                    );

                    ?>
                  </a>
                </div>


                <div>

                    <strong>
                        <?php echo htmlspecialchars($user_name); ?>
                    </strong>

                    <span>
                        <?php echo htmlspecialchars($user_post); ?>
                    </span>

                </div>


            </div>


        </div>


    </header>



    <!-- =========================
         CONTENT
    ========================= -->

    <section class="content">


        <!-- =========================
             WELCOME
        ========================= -->

        <div class="welcome-card">


            <div class="welcome-text">


                <p>
                    Welcome back 👋
                </p>


                <h2>

                    <?php
                    echo htmlspecialchars($user_name);
                    ?>

                </h2>


                <span>

                    Here's what's happening
                    with your warehouse today.

                </span>


            </div>


            <div class="warehouse-icon">

                <i data-lucide="warehouse"></i>

            </div>


        </div>



        <!-- =========================
             SUMMARY CARDS
        ========================= -->

        <div class="cards">


            <!-- PRODUCTS -->

            <div class="card">

                <div class="card-top">

                    <div class="card-icon blue">

                        <i data-lucide="package"></i>

                    </div>

                    <span>Products</span>

                </div>


                <h2>

                    <?php
                    echo $total_products;
                    ?>

                </h2>


                <p>
                    Total products
                </p>

            </div>



            <!-- CATEGORIES -->

            <div class="card">

                <div class="card-top">

                    <div class="card-icon purple">

                        <i data-lucide="folder"></i>

                    </div>

                    <span>Categories</span>

                </div>


                <h2>

                    <?php
                    echo $total_categories;
                    ?>

                </h2>


                <p>
                    Product categories
                </p>

            </div>



            <!-- SUPPLIERS -->

            <div class="card">

                <div class="card-top">

                    <div class="card-icon orange">

                        <i data-lucide="truck"></i>

                    </div>

                    <span>Suppliers</span>

                </div>


                <h2>

                    <?php
                    echo $total_suppliers;
                    ?>

                </h2>


                <p>
                    Registered suppliers
                </p>

            </div>



            <!-- EMPLOYEES -->

            <div class="card">

                <div class="card-top">

                    <div class="card-icon green">

                        <i data-lucide="users"></i>

                    </div>

                    <span>Employees</span>

                </div>


                <h2>

                    <?php
                    echo $total_users;
                    ?>

                </h2>


                <p>
                    Registered users
                </p>

            </div>


        </div>



        <!-- =========================
             PRODUCTS
        ========================= -->

        <div class="products-box">


            <div class="products-header">


                <div>

                    <h2>Products</h2>

                    <p>
                        Recently added products
                    </p>

                </div>


                <div class="search-box">

                    <i data-lucide="search"></i>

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

                            <th>CATEGORY</th>

                            <th>SUPPLIER</th>

                            <th>PURCHASE</th>

                            <th>SELLING</th>

                            <th>QUANTITY</th>

                            <th>STATUS</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (
                        $product_list_result &&
                        mysqli_num_rows($product_list_result) > 0
                    ) {

                        while (
                            $row =
                            mysqli_fetch_assoc(
                                $product_list_result
                            )
                        ) {


                            $status = getStatus(
                                $row['quantity'],
                                10
                            );


                    ?>


                    <tr>


                        <!-- PRODUCT -->

                        <td>

                            <div class="product-info">

    <?php if (!empty($row['image'])) { ?>

   

    <img
        src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
        alt="Product"
        class="product-image"
    >

<?php } else { ?>

    <div class="product-placeholder">
        <i data-lucide="package"></i>
    </div>

<?php } ?>

    <div>

        <strong>
            <?php
            echo htmlspecialchars($row['product_name']);
            ?>
        </strong>

        <!-- <small>
            Warehouse product
        </small> -->

    </div>

</div>

                                    <strong>

                                        <?php

                                        echo htmlspecialchars(
                                            $row['product_name']
                                        );

                                        ?>

                                    </strong>

                                    <small>
                                        Warehouse product
                                    </small>

                                </div>


                            </div>

                        </td>


                        <!-- BARCODE -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['barcode']
                            );

                            ?>

                        </td>


                        <!-- CATEGORY -->

                        <td>

                         

    <span class="category-tag">

        <?php

        echo !empty($row['category'])
            ? htmlspecialchars($row['category'])
            : "N/A";

        ?>

    </span>

</td>
                


                        <!-- SUPPLIER -->

                        <td>

    <?php

    echo !empty($row['supplier'])
        ? htmlspecialchars($row['supplier'])
        : "N/A";

    ?>

</td>


                        <!-- PURCHASE -->

                        <td>

                            ₹<?php

                            echo number_format(
                                $row['purchase_price'],
                                2
                            );

                            ?>

                        </td>


                        <!-- SELLING -->

                        <td class="selling-price">

                            ₹<?php

                            echo number_format(
                                $row['selling_price'],
                                2
                            );

                            ?>

                        </td>


                        <!-- QUANTITY -->

                        <td class="quantity">

                            <?php

                            echo $row['quantity'];

                            ?>

                        </td>


                        <!-- STATUS -->

                        <td>

                            <?php

                            if ($status == "In Stock") {

                            ?>

                                <span class="status in-stock">

                                    <span></span>

                                    In Stock

                                </span>

                            <?php

                            } else {

                            ?>

                                <span class="status low-stock">

                                    <span></span>

                                    Low Stock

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
                                colspan="8"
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


        </div>


    </section>


</main>



<script>

    lucide.createIcons();


    /* =========================
       PRODUCT SEARCH
    ========================= */

    const searchInput =
        document.getElementById("productSearch");

    searchInput.addEventListener(
        "keyup",
        function () {

            const search =
                this.value.toLowerCase();

            const rows =
                document.querySelectorAll(
                    "#productTable tbody tr"
                );


            rows.forEach(function (row) {

                const text =
                    row.innerText.toLowerCase();

                if (text.includes(search)) {

                    row.style.display = "";

                } else {

                    row.style.display = "none";

                }

            });

        }
    );

</script>


</body>

</html>


<?php

mysqli_close($conn);

?>

