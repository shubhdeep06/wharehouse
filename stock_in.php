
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


$row = [];
$message = "";


/* =========================
   SEARCH PRODUCT
========================= */

if (isset($_POST['search'])) {

    $search = $_POST['search_text'];


    $sql = "SELECT
                barcode,
                product_name,
                quantity,
                selling_price,
                purchase_price,
                image

            FROM products

            WHERE barcode='$search'
            OR product_name LIKE '%$search%'";


    $result = mysqli_query($conn, $sql);


    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

    } else {

        echo "<script>
                alert('Product Not Found');
              </script>";

    }

}


/* =========================
   STOCK IN
========================= */

if (isset($_POST['stockin'])) {

    $barcode = $_POST['barcode'];

    $supplier_name = $_POST['supplier_name'];

    $stock_qty = $_POST['stock_qty'];

    $purchase_price = $_POST['purchase_price'];

    $invoice_no = $_POST['invoice_no'];

    $remarks = $_POST['remarks'];


    /* Check quantity */

    if ($stock_qty <= 0) {

        echo "<script>
                alert('Stock Quantity must be greater than 0');
              </script>";

    } else {


        /* Insert stock record */

        $insert = "INSERT INTO stock_in
                  (
                    barcode,
                    supplier_name,
                    stock_qty,
                    purchase_price,
                    invoice_no,
                    remarks
                  )

                  VALUES
                  (
                    '$barcode',
                    '$supplier_name',
                    '$stock_qty',
                    '$purchase_price',
                    '$invoice_no',
                    '$remarks'
                  )";


        if (mysqli_query($conn, $insert)) {


            /* Increase product quantity */

            $update = "UPDATE products

                       SET quantity = quantity + $stock_qty

                       WHERE barcode='$barcode'";


            mysqli_query($conn, $update);


            $message = "Stock Added Successfully";


            /* Get updated product */

            $get = "SELECT
                        barcode,
                        product_name,
                        quantity,
                        selling_price,
                        purchase_price,
                        image

                    FROM products

                    WHERE barcode='$barcode'";


            $result = mysqli_query($conn, $get);

            $row = mysqli_fetch_assoc($result);


        } else {

            echo "Error: " . mysqli_error($conn);

        }

    }

}


/* =========================
   STOCK IN HISTORY
========================= */

$history = mysqli_query($conn, "

    SELECT
        s.stockin_date,
        s.barcode,
        p.product_name,
        s.supplier_name,
        s.stock_qty,
        s.invoice_no

    FROM stock_in s

    JOIN products p
    ON s.barcode = p.barcode

    ORDER BY s.stockin_id DESC

    LIMIT 5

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

    <link
        rel="stylesheet"
        href="stock_in.css"
    >

    <title>Stock In</title>

</head>


<body>


<!-- =========================
     SEARCH PRODUCT
========================= -->

<form
    action="stock_in.php"
    method="POST"
>

    <div class="search-box">

        <input
            type="text"
            name="search_text"
            placeholder="Search by Barcode or Product Name"
            required
        >

        <button
            type="submit"
            name="search"
        >
            Search
        </button>

    </div>

</form>


<!-- =========================
     SUCCESS MESSAGE
========================= -->

<?php

if ($message != "") {

?>

    <div class="success">

        <?php echo $message; ?>

    </div>

<?php

}

?>


<!-- =========================
     PRODUCT DETAILS
========================= -->

<?php

if (isset($row['barcode'])) {

?>

<div class="product-card">


    <!-- PRODUCT IMAGE -->

    <div class="product-image">

        <img
            src="images/<?php echo $row['image']; ?>"
        >

    </div>


    <!-- PRODUCT DETAILS -->

    <div class="product-details">

        <h2>Product Details</h2>


        <p>
            <strong>Product Name:</strong>

            <?php echo $row['product_name']; ?>
        </p>


        <p>
            <strong>Barcode:</strong>

            <?php echo $row['barcode']; ?>
        </p>


        <p>
            <strong>Purchase Price:</strong>

            ₹<?php echo $row['purchase_price']; ?>
        </p>


        <p>
            <strong>Selling Price:</strong>

            ₹<?php echo $row['selling_price']; ?>
        </p>


        <p>
            <strong>Quantity:</strong>

            <?php echo $row['quantity']; ?>
        </p>


        <!-- =========================
             STOCK IN FORM
        ========================= -->

        <form
            action="stock_in.php"
            method="POST"
        >

            <div class="stock-form">


                <h2>Stock In Details</h2>


                <!-- BARCODE -->

                <input
                    type="hidden"
                    name="barcode"
                    value="<?php echo $row['barcode']; ?>"
                >


                <!-- QUANTITY -->

                <label>Stock Quantity</label>

                <input
                    type="number"
                    name="stock_qty"
                    placeholder="Enter Received Quantity"
                    min="1"
                    required
                >


                <!-- PURCHASE PRICE -->

                <label>Purchase Price (₹)</label>

                <input
                    type="number"
                    name="purchase_price"
                    step="0.01"
                    placeholder="Enter Purchase Price"
                    value="<?php echo $row['purchase_price']; ?>"
                    required
                >


                <!-- SUPPLIER -->

                <label>Supplier Name</label>

                <input
                    type="text"
                    name="supplier_name"
                    placeholder="Enter Supplier Name"
                    required
                >


                <!-- INVOICE -->

                <label>Invoice Number</label>

                <input
                    type="text"
                    name="invoice_no"
                    placeholder="Enter Invoice Number"
                >


                <!-- REMARKS -->

                <label>Remarks</label>

                <textarea
                    name="remarks"
                    rows="4"
                    placeholder="Enter Remarks"
                ></textarea>


                <!-- ADD STOCK -->

                <button
                    type="submit"
                    name="stockin"
                    onclick="return confirm('Are you sure you want to add this stock?')"
                >
                    Add Stock
                </button>


            </div>

        </form>


    </div>

</div>


<!-- =========================
     STOCK HISTORY
========================= -->

<div class="history">

    <h2>Recent Stock In History</h2>


    <table>

        <tr>

            <th>Date</th>

            <th>Product</th>

            <th>Barcode</th>

            <th>Supplier</th>

            <th>Quantity</th>

            <th>Invoice</th>

        </tr>


        <?php

        while ($his = mysqli_fetch_assoc($history)) {

        ?>

        <tr>

            <td>
                <?php echo $his['stockin_date']; ?>
            </td>

            <td>
                <?php echo $his['product_name']; ?>
            </td>

            <td>
                <?php echo $his['barcode']; ?>
            </td>

            <td>
                <?php echo $his['supplier_name']; ?>
            </td>

            <td>
                <?php echo $his['stock_qty']; ?>
            </td>

            <td>
                <?php echo $his['invoice_no']; ?>
            </td>

        </tr>

        <?php

        }

        ?>

    </table>

</div>


<?php

}

?>


<?php

mysqli_close($conn);

?>

</body>

</html>

