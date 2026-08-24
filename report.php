
<?php

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


/* =========================
   SUMMARY DATA
========================= */

/* Total Products */
$product_sql = "SELECT COUNT(*) AS total FROM products";
$product_result = mysqli_query($conn, $product_sql);
$product_data = mysqli_fetch_assoc($product_result);
$total_products = $product_data['total'];


/* Total Stock In */
$stockin_sql = "SELECT COALESCE(SUM(stock_qty), 0) AS total FROM stock_in";
$stockin_result = mysqli_query($conn, $stockin_sql);
$stockin_data = mysqli_fetch_assoc($stockin_result);
$total_stockin = $stockin_data['total'];


/* Total Stock Out */
$stockout_sql = "SELECT COALESCE(SUM(stock_qty), 0) AS total FROM stock_out";
$stockout_result = mysqli_query($conn, $stockout_sql);
$stockout_data = mysqli_fetch_assoc($stockout_result);
$total_stockout = $stockout_data['total'];


/* Low Stock */
$lowstock_sql = "SELECT COUNT(*) AS total
                 FROM products
                 WHERE quantity <= minimum_stock";

$lowstock_result = mysqli_query($conn, $lowstock_sql);
$lowstock_data = mysqli_fetch_assoc($lowstock_result);
$low_stock = $lowstock_data['total'];


/* =========================
   DEFAULT REPORT
========================= */

$report_type = "";
$date_from = "";
$date_to = "";

$report_result = null;


/* =========================
   GENERATE REPORT
========================= */

if (isset($_POST['generate'])) {

    $report_type = $_POST['report_type'];
    $date_from = $_POST['date_from'];
    $date_to = $_POST['date_to'];


    /* =========================
       STOCK IN REPORT
    ========================= */

    if ($report_type == "stock_in") {

        $sql = "SELECT
                    s.stockin_date,
                    p.product_name,
                    s.barcode,
                    s.supplier_name,
                    s.stock_qty,
                    s.purchase_price,
                    s.invoice_no

                FROM stock_in s

                JOIN products p
                ON s.barcode = p.barcode

                WHERE DATE(s.stockin_date)
                BETWEEN '$date_from' AND '$date_to'

                ORDER BY s.stockin_date DESC";

        $report_result = mysqli_query($conn, $sql);
    }


    /* =========================
       STOCK OUT REPORT
    ========================= */

    elseif ($report_type == "stock_out") {

        $sql = "SELECT
                    s.stockout_date,
                    p.product_name,
                    s.barcode,
                    s.reason,
                    s.destination,
                    s.stock_qty,
                    s.selling_price,
                    s.invoice_no

                FROM stock_out s

                JOIN products p
                ON s.barcode = p.barcode

                WHERE DATE(s.stockout_date)
                BETWEEN '$date_from' AND '$date_to'

                ORDER BY s.stockout_date DESC";

        $report_result = mysqli_query($conn, $sql);
    }


    /* =========================
       PRODUCT REPORT
    ========================= */

    elseif ($report_type == "products") {

        $sql = "SELECT
                    barcode,
                    product_name,
                    quantity,
                    purchase_price,
                    selling_price,
                    minimum_stock

                FROM products

                ORDER BY product_name ASC";

        $report_result = mysqli_query($conn, $sql);
    }


    /* =========================
       LOW STOCK REPORT
    ========================= */

    elseif ($report_type == "low_stock") {

        $sql = "SELECT
                    barcode,
                    product_name,
                    quantity,
                    minimum_stock,
                    purchase_price,
                    selling_price

                FROM products

                WHERE quantity <= minimum_stock

                ORDER BY quantity ASC";

        $report_result = mysqli_query($conn, $sql);
    }


    /* =========================
       SUPPLIER REPORT
    ========================= */

    elseif ($report_type == "suppliers") {

        $sql = "SELECT
                    supplier_id,
                    supplier_name,
                    phone,
                    email,
                    address

                FROM suppliers

                ORDER BY supplier_name ASC";

        $report_result = mysqli_query($conn, $sql);
    }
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

    <title>Reports</title>

    <link rel="stylesheet" href="report.css">

</head>


<body>


<div class="container">


    <!-- =========================
         HEADER
    ========================= -->

    <div class="header">

        <div>

            <h1>📊 Reports</h1>

            <p>
                View and generate warehouse reports
            </p>

        </div>


        <a
            href="dashboard.php"
            class="back-btn"
        >
            ← Back to Dashboard
        </a>

    </div>


    <!-- =========================
         SUMMARY CARDS
    ========================= -->

    <div class="summary">


        <div class="card">

            <div class="card-icon">
                📦
            </div>

            <div>

                <p>Total Products</p>

                <h2>
                    <?php echo $total_products; ?>
                </h2>

            </div>

        </div>


        <div class="card">

            <div class="card-icon">
                ⬆️
            </div>

            <div>

                <p>Total Stock In</p>

                <h2>
                    <?php echo $total_stockin; ?>
                </h2>

            </div>

        </div>


        <div class="card">

            <div class="card-icon">
                ⬇️
            </div>

            <div>

                <p>Total Stock Out</p>

                <h2>
                    <?php echo $total_stockout; ?>
                </h2>

            </div>

        </div>


        <div class="card low-card">

            <div class="card-icon">
                ⚠️
            </div>

            <div>

                <p>Low Stock</p>

                <h2>
                    <?php echo $low_stock; ?>
                </h2>

            </div>

        </div>


    </div>


    <!-- =========================
         GENERATE REPORT
    ========================= -->

    <div class="report-box">

        <h2>Generate Report</h2>

        <form
            action="report.php"
            method="POST"
        >


            <div class="form-row">


                <div class="form-group">

                    <label>
                        Report Type
                    </label>

                    <select
                        name="report_type"
                        required
                    >

                        <option value="">
                            Select Report
                        </option>

                        <option
                            value="stock_in"
                            <?php
                            if ($report_type == "stock_in") {
                                echo "selected";
                            }
                            ?>
                        >
                            Stock In Report
                        </option>

                        <option
                            value="stock_out"
                            <?php
                            if ($report_type == "stock_out") {
                                echo "selected";
                            }
                            ?>
                        >
                            Stock Out Report
                        </option>

                        <option
                            value="products"
                            <?php
                            if ($report_type == "products") {
                                echo "selected";
                            }
                            ?>
                        >
                            Product Report
                        </option>

                        <option
                            value="low_stock"
                            <?php
                            if ($report_type == "low_stock") {
                                echo "selected";
                            }
                            ?>
                        >
                            Low Stock Report
                        </option>

                        <option
                            value="suppliers"
                            <?php
                            if ($report_type == "suppliers") {
                                echo "selected";
                            }
                            ?>
                        >
                            Supplier Report
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        Date From
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        value="<?php echo $date_from; ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Date To
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        value="<?php echo $date_to; ?>"
                    >

                </div>


                <div class="form-group button-group">

                    <button
                        type="submit"
                        name="generate"
                    >
                        Generate Report
                    </button>

                </div>


            </div>

        </form>

    </div>


    <!-- =========================
         REPORT RESULT
    ========================= -->

    <?php if ($report_result !== null) { ?>


    <div class="result-box">


        <div class="result-header">

            <h2>
                Report Result
            </h2>

            <button
                onclick="window.print()"
                class="print-btn"
            >
                🖨 Print
            </button>

        </div>


        <?php if (mysqli_num_rows($report_result) > 0) { ?>


        <div class="table-container">

            <table>


                <!-- STOCK IN -->

                <?php if ($report_type == "stock_in") { ?>

                <thead>

                    <tr>

                        <th>Date</th>
                        <th>Product</th>
                        <th>Barcode</th>
                        <th>Supplier</th>
                        <th>Quantity</th>
                        <th>Purchase Price</th>
                        <th>Invoice</th>

                    </tr>

                </thead>


                <tbody>

                <?php while ($row = mysqli_fetch_assoc($report_result)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['stockin_date']; ?>
                        </td>

                        <td>
                            <?php echo $row['product_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['barcode']; ?>
                        </td>

                        <td>
                            <?php echo $row['supplier_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['stock_qty']; ?>
                        </td>

                        <td>
                            ₹<?php echo $row['purchase_price']; ?>
                        </td>

                        <td>
                            <?php echo $row['invoice_no']; ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>


                <!-- STOCK OUT -->

                <?php } elseif ($report_type == "stock_out") { ?>

                <thead>

                    <tr>

                        <th>Date</th>
                        <th>Product</th>
                        <th>Barcode</th>
                        <th>Reason</th>
                        <th>Destination</th>
                        <th>Quantity</th>
                        <th>Selling Price</th>
                        <th>Invoice</th>

                    </tr>

                </thead>


                <tbody>

                <?php while ($row = mysqli_fetch_assoc($report_result)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['stockout_date']; ?>
                        </td>

                        <td>
                            <?php echo $row['product_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['barcode']; ?>
                        </td>

                        <td>
                            <?php echo $row['reason']; ?>
                        </td>

                        <td>
                            <?php echo $row['destination']; ?>
                        </td>

                        <td>
                            <?php echo $row['stock_qty']; ?>
                        </td>

                        <td>
                            ₹<?php echo $row['selling_price']; ?>
                        </td>

                        <td>
                            <?php echo $row['invoice_no']; ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>


                <!-- PRODUCTS -->

                <?php } elseif ($report_type == "products") { ?>

                <thead>

                    <tr>

                        <th>Barcode</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Purchase Price</th>
                        <th>Selling Price</th>
                        <th>Minimum Stock</th>

                    </tr>

                </thead>


                <tbody>

                <?php while ($row = mysqli_fetch_assoc($report_result)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['barcode']; ?>
                        </td>

                        <td>
                            <?php echo $row['product_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['quantity']; ?>
                        </td>

                        <td>
                            ₹<?php echo $row['purchase_price']; ?>
                        </td>

                        <td>
                            ₹<?php echo $row['selling_price']; ?>
                        </td>

                        <td>
                            <?php echo $row['minimum_stock']; ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>


                <!-- LOW STOCK -->

                <?php } elseif ($report_type == "low_stock") { ?>

                <thead>

                    <tr>

                        <th>Barcode</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Minimum Stock</th>
                        <th>Purchase Price</th>
                        <th>Selling Price</th>

                    </tr>

                </thead>


                <tbody>

                <?php while ($row = mysqli_fetch_assoc($report_result)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['barcode']; ?>
                        </td>

                        <td>
                            <?php echo $row['product_name']; ?>
                        </td>

                        <td class="low">
                            <?php echo $row['quantity']; ?>
                        </td>

                        <td>
                            <?php echo $row['minimum_stock']; ?>
                        </td>

                        <td>
                            ₹<?php echo $row['purchase_price']; ?>
                        </td>

                        <td>
                            ₹<?php echo $row['selling_price']; ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>


                <!-- SUPPLIERS -->

                <?php } elseif ($report_type == "suppliers") { ?>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Supplier Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>

                    </tr>

                </thead>


                <tbody>

                <?php while ($row = mysqli_fetch_assoc($report_result)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['supplier_id']; ?>
                        </td>

                        <td>
                            <?php echo $row['supplier_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['phone']; ?>
                        </td>

                        <td>
                            <?php echo $row['email']; ?>
                        </td>

                        <td>
                            <?php echo $row['address']; ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

                <?php } ?>


            </table>

        </div>


        <?php } else { ?>

            <div class="no-data">

                No data found for the selected report.

            </div>

        <?php } ?>


    </div>


    <?php } ?>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>


<!-- 


### What you have after this

Your Reports page will have:

**4 summary cards**

* 📦 Total Products
* ⬆️ Total Stock In
* ⬇️ Total Stock Out
* ⚠️ Low Stock

Then:

**Generate Report**

* Stock In
* Stock Out
* Products
* Low Stock
* Suppliers
* Date From
* Date To

Then the **report table** appears after clicking **Generate Report**.

And **Print** will print only the report table.

**One thing to check:** your database column names must match the names we've been using, especially `minimum_stock`, `stockin_date`, and `stockout_date`. If those are different in your database, tell me the column names and I'll adjust the code. -->
