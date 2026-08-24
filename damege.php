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

$con = mysqli_connect("localhost", "root", "", "login");

if (!$con) {

    die("Connection Failed: " . mysqli_connect_error());

}


$row = [];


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
                image

            FROM products

            WHERE barcode = '$search'
               OR product_name LIKE '%$search%'

            LIMIT 1";


    $result = mysqli_query($con, $sql);


    if (!$result) {

        die("SQL Error: " . mysqli_error($con));

    }


    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

    } else {

        echo "<script>
                alert('Product Not Found');
              </script>";

    }

}


/* =========================
   RECORD DAMAGED PRODUCT
========================= */

if (isset($_POST['submit'])) {

    $barcode = $_POST['barcode'];
    $damage_qty = $_POST['damage_qty'];
    $reason = $_POST['reason'];
    $remarks = $_POST['remarks'];


    /* =========================
       CHECK DAMAGE QUANTITY
    ========================= */

    if ($damage_qty <= 0) {

        echo "<script>
                alert('Damage quantity must be greater than 0');
                window.history.back();
              </script>";

        exit();

    }


    /* =========================
       GET CURRENT STOCK
    ========================= */

    $stock_sql = "SELECT quantity
                  FROM products
                  WHERE barcode = '$barcode'";


    $stock_result = mysqli_query($con, $stock_sql);


    if (!$stock_result) {

        die("SQL Error: " . mysqli_error($con));

    }


    if (mysqli_num_rows($stock_result) == 0) {

        echo "<script>
                alert('Product not found');
                window.location.href='damege.php';
              </script>";

        exit();

    }


    $stock_data = mysqli_fetch_assoc($stock_result);

    $available_stock = $stock_data['quantity'];


    /* =========================
       CHECK AVAILABLE STOCK
    ========================= */

    if ($damage_qty > $available_stock) {

        echo "<script>
                alert('Damage quantity cannot be greater than available stock');
                window.history.back();
              </script>";

        exit();

    }


    /* =========================
       INSERT DAMAGE RECORD
    ========================= */

    $sql = "INSERT INTO damaged_products
            (
                barcode,
                damage_qty,
                reason,
                remarks
            )

            VALUES
            (
                '$barcode',
                '$damage_qty',
                '$reason',
                '$remarks'
            )";


    if (mysqli_query($con, $sql)) {


        /* =========================
           REDUCE PRODUCT STOCK
        ========================= */

        $update = "UPDATE products

                   SET quantity = quantity - $damage_qty

                   WHERE barcode = '$barcode'";


        if (mysqli_query($con, $update)) {

            echo "<script>

                    alert('Damaged product recorded successfully');

                    window.location.href = 'damege.php';

                  </script>";

            exit();

        } else {

            die("Stock Update Error: " . mysqli_error($con));

        }


    } else {

        die("Damage Record Error: " . mysqli_error($con));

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

    <link rel="stylesheet" href="damege.css">

    <title>Damaged Product</title>

</head>


<body>


<div class="container">


    <!-- =========================
         SEARCH PRODUCT
    ========================== -->

    <form
        action="damege.php"
        method="post"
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
         PRODUCT DETAILS
    ========================== -->

    <?php if (!empty($row)) { ?>


    <div class="product-card">


        <!-- PRODUCT IMAGE -->

        <div class="product-image">

            <img
                src="images/<?php echo $row['image']; ?>"
                alt="Product Image"
            >

        </div>


        <!-- PRODUCT DETAILS -->

        <div class="product-details">

            <h2>
                Product Details
            </h2>


            <p>

                <strong>
                    Product Name:
                </strong>

                <?php echo $row['product_name']; ?>

            </p>


            <p>

                <strong>
                    Barcode:
                </strong>

                <?php echo $row['barcode']; ?>

            </p>


            <p>

                <strong>
                    Available Stock:
                </strong>

                <?php echo $row['quantity']; ?>

            </p>


            <p>

                <strong>
                    Selling Price:
                </strong>

                ₹<?php echo $row['selling_price']; ?>

            </p>


            <!-- =========================
                 DAMAGE FORM
            ========================== -->

            <div class="damage-form">


                <form
                    action="damege.php"
                    method="post"
                >


                    <!-- BARCODE -->

                    <input
                        type="hidden"
                        name="barcode"
                        value="<?php echo $row['barcode']; ?>"
                    >


                    <!-- DAMAGE QUANTITY -->

                    <label>
                        Damage Quantity
                    </label>

                    <input
                        type="number"
                        name="damage_qty"
                        placeholder="Enter Damage Quantity"
                        min="1"
                        max="<?php echo $row['quantity']; ?>"
                        required
                    >


                    <!-- REASON -->

                    <label>
                        Reason
                    </label>

                    <select
                        name="reason"
                        required
                    >

                        <option value="">
                            Select Reason
                        </option>

                        <option value="Expired">
                            Expired
                        </option>

                        <option value="Broken">
                            Broken
                        </option>

                        <option value="Leakage">
                            Leakage
                        </option>

                        <option value="Manufacturing Defect">
                            Manufacturing Defect
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>


                    <!-- REMARKS -->

                    <label>
                        Remarks
                    </label>

                    <textarea
                        placeholder="Enter Remarks"
                        name="remarks"
                    ></textarea>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        name="submit"
                        onclick="return confirm('Are you sure you want to record this damaged product?')"
                    >
                        Record Damage
                    </button>


                </form>


            </div>


        </div>


    </div>


    <?php } ?>


</div>


</body>

</html>


<?php

mysqli_close($con);

?>