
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
            OR product_name LIKE '%$search%'

            LIMIT 1";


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
   STOCK OUT
========================= */

if (isset($_POST['stockout'])) {

    $barcode = $_POST['barcode'];

    $destination = $_POST['destination'];

    $reason = $_POST['reason'];

    $stock_qty = $_POST['stock_qty'];

    $selling_price = $_POST['selling_price'];

    $invoice_no = $_POST['invoice_no'];

    $remarks = $_POST['remarks'];


    /* =========================
       OTHER REASON
    ========================= */

    if ($reason == "Other") {

        $reason = $_POST['other_reason'];

    }


    /* =========================
       CHECK QUANTITY
    ========================= */

    if ($stock_qty <= 0) {

        echo "<script>
                alert('Stock Quantity must be greater than 0');
              </script>";

    } else {


        /* =========================
           GET CURRENT STOCK
        ========================= */

        $current = mysqli_query(
            $conn,
            "SELECT quantity
             FROM products
             WHERE barcode='$barcode'"
        );


        $data = mysqli_fetch_assoc($current);


        /* =========================
           CHECK AVAILABLE STOCK
        ========================= */

        if ($stock_qty > $data['quantity']) {

            echo "<script>
                    alert('Not enough stock available');
                  </script>";

        } else {


            /* =========================
               INSERT STOCK OUT
            ========================= */

            $insert = "INSERT INTO stock_out
                      (
                        barcode,
                        destination,
                        reason,
                        stock_qty,
                        selling_price,
                        invoice_no,
                        remarks
                      )

                      VALUES
                      (
                        '$barcode',
                        '$destination',
                        '$reason',
                        '$stock_qty',
                        '$selling_price',
                        '$invoice_no',
                        '$remarks'
                      )";


            if (mysqli_query($conn, $insert)) {


                /* =========================
                   DECREASE PRODUCT QUANTITY
                ========================= */

                $update = "UPDATE products

                           SET quantity = quantity - $stock_qty

                           WHERE barcode='$barcode'";


                mysqli_query($conn, $update);


                $message = "Stock Out Completed Successfully";


                /* =========================
                   GET UPDATED PRODUCT
                ========================= */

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

}


/* =========================
   STOCK OUT HISTORY
========================= */

$history = mysqli_query($conn, "

    SELECT
        s.stockout_date,
        p.product_name,
        s.barcode,
        s.reason,
        s.destination,
        s.stock_qty,
        s.invoice_no

    FROM stock_out s

    JOIN products p
    ON s.barcode = p.barcode

    ORDER BY s.stockout_id DESC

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
        href="stock_out.css"
    >

    <title>Stock Out</title>

</head>


<body>


<!-- =========================
     SEARCH PRODUCT
========================= -->

<form
    action="stock_out.php"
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

            <strong>Available Quantity:</strong>

            <?php echo $row['quantity']; ?>

        </p>


        <!-- =========================
             STOCK OUT FORM
        ========================= -->

        <form
            action="stock_out.php"
            method="POST"
        >

            <div class="stock-form">


                <h2>Stock Out Details</h2>


                <!-- BARCODE -->

                <input
                    type="hidden"
                    name="barcode"
                    value="<?php echo $row['barcode']; ?>"
                >


                <!-- STOCK QUANTITY -->

                <label>Stock Quantity</label>

                <input
                    type="number"
                    name="stock_qty"
                    placeholder="Enter Quantity"
                    min="1"
                    required
                >


                <!-- SELLING PRICE -->

                <label>Selling Price (₹)</label>

                <input
                    type="number"
                    name="selling_price"
                    value="<?php echo $row['selling_price']; ?>"
                    readonly
                >


                <!-- DESTINATION -->

                <label>Destination</label>

                <select
                    name="destination"
                    required
                >

                    <option value="">
                        Select Destination
                    </option>

                    <option>
                        Retail Store
                    </option>

                    <option>
                        Customer
                    </option>

                    <option>
                        Branch Warehouse
                    </option>

                    <option>
                        Distributor
                    </option>

                    <option>
                        Supplier (Return)
                    </option>

                    <option>
                        Damaged Goods Area
                    </option>

                    <option>
                        Expired Goods Area
                    </option>

                    <option>
                        Testing / Quality Check
                    </option>

                    <option>
                        Other
                    </option>

                </select>


                <!-- REASON -->

                <label>Reason</label>

                <select
                    id="reason"
                    name="reason"
                    onchange="showReason()"
                    required
                >

                    <option value="">
                        Select Reason
                    </option>

                    <option>
                        Sale
                    </option>

                    <option>
                        Transfer
                    </option>

                    <option>
                        Customer Order
                    </option>

                    <option>
                        Supplier Return
                    </option>

                    <option>
                        Damaged
                    </option>

                    <option>
                        Expired
                    </option>

                    <option>
                        Quality Check
                    </option>

                    <option>
                        Other
                    </option>

                </select>


                <!-- OTHER REASON -->

                <div
                    id="otherReasonBox"
                    style="display:none; margin-top:10px;"
                >

                    <input
                        type="text"
                        id="otherReason"
                        name="other_reason"
                        placeholder="Enter Reason"
                    >

                </div>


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


                <!-- STOCK OUT BUTTON -->

                <button
                    type="submit"
                    name="stockout"
                    onclick="return confirm('Are you sure you want to stock out this product?')"
                >
                    Stock Out
                </button>


            </div>

        </form>


    </div>

</div>


<!-- =========================
     HISTORY
========================= -->

<div class="history">

    <h2>Recent Stock Out History</h2>


    <table>

        <tr>

            <th>Date</th>

            <th>Product</th>

            <th>Barcode</th>

            <th>Reason</th>

            <th>Destination</th>

            <th>Quantity</th>

            <th>Invoice</th>

        </tr>


        <?php

        while ($his = mysqli_fetch_assoc($history)) {

        ?>

        <tr>

            <td>
                <?php echo $his['stockout_date']; ?>
            </td>

            <td>
                <?php echo $his['product_name']; ?>
            </td>

            <td>
                <?php echo $his['barcode']; ?>
            </td>

            <td>
                <?php echo $his['reason']; ?>
            </td>

            <td>
                <?php echo $his['destination']; ?>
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


<script src="stock_out.js"></script>


</body>

</html>

