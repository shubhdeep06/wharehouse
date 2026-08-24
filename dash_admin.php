
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed");
}


/* =========================
   CHECK LOGIN
========================= */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


/* =========================
   DASHBOARD COUNTS
========================= */

$product_sql = "SELECT COUNT(*) AS total FROM products";
$product_result = mysqli_query($conn, $product_sql);
$product_data = mysqli_fetch_assoc($product_result);
$total_product = $product_data['total'];


$category_sql = "SELECT COUNT(*) AS total FROM categories";
$category_result = mysqli_query($conn, $category_sql);
$category_data = mysqli_fetch_assoc($category_result);
$total_category = $category_data['total'];


$supplier_sql = "SELECT COUNT(*) AS total FROM suppliers";
$supplier_result = mysqli_query($conn, $supplier_sql);
$supplier_data = mysqli_fetch_assoc($supplier_result);
$total_supplier = $supplier_data['total'];


$emp_sql = "SELECT COUNT(*) AS total FROM users";
$emp_result = mysqli_query($conn, $emp_sql);
$emp_data = mysqli_fetch_assoc($emp_result);
$total_emp = $emp_data['total'];


/* =========================
   PRODUCT HISTORY
========================= */

$history = mysqli_query($conn, "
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
        image,
        created_at
    FROM products
    ORDER BY created_at DESC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Dashboard | Warehouse Inventory</title>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="stylesheet" href="dash_admin.css">

</head>


<body>


<!-- MOBILE OVERLAY -->

<div class="overlay" id="overlay"></div>


<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar" id="sidebar">

    <div class="sidebar-logo">

        <div class="logo-icon">
            <i data-lucide="package"></i>
        </div>

        <div>
            <h2>Warehouse</h2>
            <span>Inventory System</span>
        </div>

    </div>


    <div class="menu-section">

        <p class="menu-title">MAIN</p>

        <a href="dash_admin.php" class="menu-item active">

            <i data-lucide="layout-dashboard"></i>

            <span>Dashboard</span>

        </a>


        <a href="product.php" class="menu-item">

            <i data-lucide="package"></i>

            <span>Products</span>

        </a>


        <a href="category.php" class="menu-item">

            <i data-lucide="folders"></i>

            <span>Categories</span>

        </a>


        <a href="suppliers.php" class="menu-item">

            <i data-lucide="truck"></i>

            <span>Suppliers</span>

        </a>

    </div>


    <div class="menu-section">

        <p class="menu-title">INVENTORY</p>

        <a href="stock_in.php" class="menu-item">

            <i data-lucide="arrow-down-to-line"></i>

            <span>Stock In</span>

        </a>


        <a href="stock_out.php" class="menu-item">

            <i data-lucide="arrow-up-from-line"></i>

            <span>Stock Out</span>

        </a>


        <a href="damege.php" class="menu-item">

            <i data-lucide="triangle-alert"></i>

            <span>Damaged Products</span>

        </a>

    </div>


    <div class="menu-section">

        <p class="menu-title">MANAGEMENT</p>

        <a href="user.php" class="menu-item">

            <i data-lucide="users"></i>

            <span>Users</span>

        </a>


        <a href="report.php" class="menu-item">

            <i data-lucide="chart-column"></i>

            <span>Reports</span>

        </a>

    </div>


    <div class="sidebar-bottom">

        <a href="setting.php" class="menu-item">

            <i data-lucide="settings"></i>

            <span>Settings</span>

        </a>


        <a href="logout.php" class="menu-item logout-menu">

            <i data-lucide="log-out"></i>

            <span>Logout</span>

        </a>

    </div>

</aside>


<!-- =========================
     MAIN AREA
========================= -->

<div class="main-wrapper">


    <!-- =========================
         TOP NAVBAR
    ========================= -->

    <header class="navbar">


        <div class="navbar-left">

            <button
                class="mobile-menu"
                id="mobileMenu"
            >

                <i data-lucide="menu"></i>

            </button>


            <div>

                <h3>Dashboard</h3>

                <span>Warehouse overview</span>

            </div>

        </div>


        <div class="navbar-right">


            <button class="notification-btn">

                <a href="notification.php">
                <i data-lucide="bell"></i>

                <span class="notification-dot"></span>
                </a>

            </button>


            <div class="profile">
                <a href="profile.php">
                <div class="profile-avatar">
                   
                    <?php
                    echo strtoupper(
                        substr($_SESSION['user_name'], 0, 1)
                    );
                    ?>
                  

                </div>
                </a>

                <div class="profile-info">

                    <strong>
                        <?php echo $_SESSION['user_name']; ?>
                    </strong>

                    <span>
                        <?php echo $_SESSION['user_post']; ?>
                    </span>

                </div>

            </div>

        </div>

    </header>


    <!-- =========================
         CONTENT
    ========================= -->

    <main class="content">


        <!-- WELCOME -->

        <section class="welcome">

            <div>

                <span class="welcome-small">
                    Welcome back 👋
                </span>

                <h1>
                    <?php echo $_SESSION['user_name']; ?>
                </h1>

                <p>
                    Here's what's happening with your warehouse today.
                </p>

            </div>


            <div class="welcome-icon">

                <i data-lucide="warehouse"></i>

            </div>

        </section>


        <!-- =========================
             STATISTICS
        ========================= -->

        <section class="cards">


            <div class="card">

                <div class="card-top">

                    <div class="card-icon blue">

                        <i data-lucide="package"></i>

                    </div>

                    <span class="card-label">
                        Products
                    </span>

                </div>


                <h2>
                    <?php echo $total_product; ?>
                </h2>

                <p>
                    Total products
                </p>

            </div>


            <div class="card">

                <div class="card-top">

                    <div class="card-icon purple">

                        <i data-lucide="folders"></i>

                    </div>

                    <span class="card-label">
                        Categories
                    </span>

                </div>


                <h2>
                    <?php echo $total_category; ?>
                </h2>

                <p>
                    Product categories
                </p>

            </div>


            <div class="card">

                <div class="card-top">

                    <div class="card-icon orange">

                        <i data-lucide="truck"></i>

                    </div>

                    <span class="card-label">
                        Suppliers
                    </span>

                </div>


                <h2>
                    <?php echo $total_supplier; ?>
                </h2>

                <p>
                    Registered suppliers
                </p>

            </div>


            <div class="card">

                <div class="card-top">

                    <div class="card-icon green">

                        <i data-lucide="users"></i>

                    </div>

                    <span class="card-label">
                        Employees
                    </span>

                </div>


                <h2>
                    <?php echo $total_emp; ?>
                </h2>

                <p>
                    Registered users
                </p>

            </div>


        </section>


        <!-- =========================
             PRODUCTS
        ========================= -->

        <section class="products-section">


            <div class="section-header">

                <div>

                    <h2>Products</h2>

                    <p>
                        Recently added products
                    </p>

                </div>


                <div class="table-search">

                    <i data-lucide="search"></i>

                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Search products..."
                    >

                </div>

            </div>


            <div class="table-wrapper">

                <table id="productTable">

                    <thead>

                        <tr>

                            <th>Product</th>
                           

                            <th>Barcode</th>

                            <th>Category</th>

                            <th>Supplier</th>

                            <th>Purchase</th>

                            <th>Selling</th>

                            <th>Quantity</th>

                            <th>Status</th>

                            <th>Created</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    if (mysqli_num_rows($history) > 0) {

                        while ($his = mysqli_fetch_assoc($history)) {

                            if ($his['quantity'] == 0) {

                                $status = "Out of Stock";
                                $status_class = "danger";

                            } elseif (
                                $his['quantity'] <= $his['minimum_stock']
                            ) {

                                $status = "Low Stock";
                                $status_class = "warning";

                            } else {

                                $status = "In Stock";
                                $status_class = "success";

                            }

                    ?>

                        <tr>

                            <td>

                                <div class="product-cell">

                                    <div class="product-image">

                                        <?php

                                        if (
                                            !empty($his['image']) &&
                                            file_exists(
                                                "images/" . $his['image']
                                            )
                                        ) {

                                        ?>

                                            <img
                                                src="images/<?php echo $his['image']; ?>"
                                                alt="Product"
                                            >

                                        <?php

                                        } else {

                                        ?>

                                            <div class="image-placeholder">

                                                <i data-lucide="package"></i>

                                            </div>

                                        <?php

                                        }

                                        ?>

                                    </div>


                                    <div>

                                        <strong>
                                            <?php
                                            echo $his['product_name'];
                                            ?>
                                        </strong>

                                        <span>
                                            <?php
                                            echo $his['description'];
                                            ?>
                                        </span>

                                    </div>

                                </div>

                            </td>


                            <td>
                                <?php echo $his['barcode']; ?>
                            </td>


                            <td>

                                <span class="category-badge">

                                    <?php
                                    echo $his['category'];
                                    ?>

                                </span>

                            </td>


                            <td>
                                <?php echo $his['supplier']; ?>
                            </td>


                            <td>
                                ₹<?php echo $his['purchase_price']; ?>
                            </td>


                            <td class="selling-price">
                                ₹<?php echo $his['selling_price']; ?>
                            </td>


                            <td>

                                <strong>
                                    <?php echo $his['quantity']; ?>
                                </strong>

                            </td>


                            <td>

                                <span
                                    class="status <?php echo $status_class; ?>"
                                >

                                    <span></span>

                                    <?php echo $status; ?>

                                </span>

                            </td>


                            <td>

                                <?php
                                echo date(
                                    "d M Y",
                                    strtotime($his['created_at'])
                                );
                                ?>

                            </td>

                        </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td
                                colspan="9"
                                class="empty-state"
                            >

                                <div>

                                    <i data-lucide="package-open"></i>

                                    <h3>No Products Found</h3>

                                    <p>
                                        No products have been added yet.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>


        </section>


    </main>


</div>


<script src="dash_admin.js"></script>

</body>

</html>

<?php

mysqli_close($conn);

?>

