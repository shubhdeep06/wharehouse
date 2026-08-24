<?php

session_start();

/* CHECK LOGIN */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


/* DATABASE CONNECTION */

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {

    die("Connection Failed: " . mysqli_connect_error());

}


/* =========================
   LOW STOCK
========================= */

$low_stock_sql = "SELECT
                    barcode,
                    product_name,
                    quantity,
                    minimum_stock
                  FROM products
                  WHERE quantity <= minimum_stock
                  ORDER BY quantity ASC";

$low_stock_result = mysqli_query($conn, $low_stock_sql);


/* =========================
   OUT OF STOCK
========================= */

$out_stock_sql = "SELECT
                    barcode,
                    product_name,
                    quantity
                  FROM products
                  WHERE quantity = 0
                  ORDER BY product_name ASC";

$out_stock_result = mysqli_query($conn, $out_stock_sql);


/* =========================
   RECENT STOCK IN
========================= */

$stock_in_sql = "SELECT
                    s.stockin_date,
                    p.product_name,
                    s.stock_qty
                 FROM stock_in s
                 JOIN products p
                 ON s.barcode = p.barcode
                 ORDER BY s.stockin_id DESC
                 LIMIT 5";

$stock_in_result = mysqli_query($conn, $stock_in_sql);


/* =========================
   RECENT STOCK OUT
========================= */

$stock_out_sql = "SELECT
                    s.stockout_date,
                    p.product_name,
                    s.stock_qty
                  FROM stock_out s
                  JOIN products p
                  ON s.barcode = p.barcode
                  ORDER BY s.stockout_id DESC
                  LIMIT 5";

$stock_out_result = mysqli_query($conn, $stock_out_sql);


/* =========================
   NOTIFICATION COUNT
========================= */

$low_count = mysqli_num_rows($low_stock_result);
$out_count = mysqli_num_rows($out_stock_result);

$total_notifications = $low_count + $out_count;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Notifications</title>

    <link rel="stylesheet" href="notification.css">

</head>


<body>


<div class="container">


    <!-- HEADER -->

    <div class="header">

        <div>

            <h1>🔔 Notifications</h1>

            <p>
                Important warehouse alerts and recent activities
            </p>

        </div>


        <a href="dash_admin.php" class="back-btn">

            ← Back to Dashboard

        </a>

    </div>



    <!-- SUMMARY -->

    <div class="summary">


        <div class="summary-card">

            <div class="summary-icon red">
                ⚠️
            </div>

            <div>

                <span>Low Stock</span>

                <h2>
                    <?php echo $low_count; ?>
                </h2>

            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon orange">
                ❌
            </div>

            <div>

                <span>Out of Stock</span>

                <h2>
                    <?php echo $out_count; ?>
                </h2>

            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon blue">
                📥
            </div>

            <div>

                <span>Recent Stock In</span>

                <h2>5</h2>

            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon purple">
                📤
            </div>

            <div>

                <span>Recent Stock Out</span>

                <h2>5</h2>

            </div>

        </div>


    </div>



    <!-- LOW STOCK -->

    <div class="notification-box">

        <div class="box-title">

            <h2>⚠️ Low Stock Alerts</h2>

            <span class="badge red-badge">

                <?php echo $low_count; ?>

            </span>

        </div>


        <?php if ($low_count > 0) { ?>


            <?php while ($row = mysqli_fetch_assoc($low_stock_result)) { ?>


                <div class="notification low">


                    <div class="notification-icon">
                        ⚠️
                    </div>


                    <div class="notification-content">

                        <h3>
                            <?php echo $row['product_name']; ?>
                        </h3>

                        <p>

                            Only
                            <strong>
                                <?php echo $row['quantity']; ?>
                            </strong>

                            units remaining.

                            Minimum stock:
                            <strong>
                                <?php echo $row['minimum_stock']; ?>
                            </strong>

                        </p>


                        <small>
                            Barcode:
                            <?php echo $row['barcode']; ?>
                        </small>

                    </div>


                    <span class="status low-status">
                        Low Stock
                    </span>


                </div>


            <?php } ?>


        <?php } else { ?>


            <div class="empty">

                <span>✓</span>

                <p>
                    No low-stock products
                </p>

            </div>


        <?php } ?>

    </div>



    <!-- OUT OF STOCK -->

    <div class="notification-box">

        <div class="box-title">

            <h2>❌ Out of Stock</h2>

            <span class="badge orange-badge">

                <?php echo $out_count; ?>

            </span>

        </div>


        <?php if ($out_count > 0) { ?>


            <?php while ($row = mysqli_fetch_assoc($out_stock_result)) { ?>


                <div class="notification out">


                    <div class="notification-icon">
                        ❌
                    </div>


                    <div class="notification-content">

                        <h3>
                            <?php echo $row['product_name']; ?>
                        </h3>

                        <p>
                            This product is currently
                            <strong>out of stock</strong>.
                        </p>

                        <small>
                            Barcode:
                            <?php echo $row['barcode']; ?>
                        </small>

                    </div>


                    <span class="status out-status">
                        Out of Stock
                    </span>


                </div>


            <?php } ?>


        <?php } else { ?>


            <div class="empty">

                <span>✓</span>

                <p>
                    No products are out of stock
                </p>

            </div>


        <?php } ?>

    </div>



    <!-- RECENT STOCK IN -->

    <div class="notification-box">

        <div class="box-title">

            <h2>📥 Recent Stock In</h2>

        </div>


        <?php while ($row = mysqli_fetch_assoc($stock_in_result)) { ?>


            <div class="activity">

                <div class="activity-icon stock-in">
                    +
                </div>


                <div>

                    <h3>
                        <?php echo $row['product_name']; ?>
                    </h3>

                    <p>

                        <?php echo $row['stock_qty']; ?>

                        units added to inventory.

                    </p>

                </div>


                <small>

                    <?php echo $row['stockin_date']; ?>

                </small>

            </div>


        <?php } ?>

    </div>



    <!-- RECENT STOCK OUT -->

    <div class="notification-box">

        <div class="box-title">

            <h2>📤 Recent Stock Out</h2>

        </div>


        <?php while ($row = mysqli_fetch_assoc($stock_out_result)) { ?>


            <div class="activity">

                <div class="activity-icon stock-out">
                    −
                </div>


                <div>

                    <h3>
                        <?php echo $row['product_name']; ?>
                    </h3>

                    <p>

                        <?php echo $row['stock_qty']; ?>

                        units removed from inventory.

                    </p>

                </div>


                <small>

                    <?php echo $row['stockout_date']; ?>

                </small>

            </div>


        <?php } ?>

    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>

