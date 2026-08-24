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

    die("Connection Failed: " . mysqli_connect_error());

}


/* =========================
   ADD SUPPLIER
========================= */

if (isset($_POST['submit'])) {

    $supplier_name = $_POST['supplier_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];


    $sql = "INSERT INTO suppliers
            (supplier_name, phone, email, address)

            VALUES
            ('$supplier_name', '$phone', '$email', '$address')";


    if (mysqli_query($conn, $sql)) {

        echo "<script>

                alert('Supplier added successfully');

                window.location.href='suppliers.php';

              </script>";

        exit();

    } else {

        echo "Error: " . mysqli_error($conn);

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

    <title>Add Supplier</title>

    <link
        rel="stylesheet"
        href="add_suplier.css"
    >

</head>


<body>


<div class="container">


    <h1>Add Supplier</h1>

    <p>Add a new supplier to the warehouse</p>


    <form
        action="add_suplier.php"
        method="POST"
    >


        <!-- SUPPLIER NAME -->

        <label>Supplier Name</label>

        <input
            type="text"
            name="supplier_name"
            placeholder="Enter supplier name"
            required
        >


        <!-- PHONE -->

        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            placeholder="Enter phone number"
            required
        >


        <!-- EMAIL -->

        <label>Email</label>

        <input
            type="email"
            name="email"
            placeholder="Enter email address"
            required
        >


        <!-- ADDRESS -->

        <label>Address</label>

        <textarea
            name="address"
            placeholder="Enter supplier address"
            rows="4"
            required
        ></textarea>


        <!-- BUTTONS -->

        <div class="buttons">


            <button
                type="submit"
                name="submit"
                class="add-btn"
            >
                Add Supplier
            </button>


            <a
                href="suppliers.php"
                class="cancel-btn"
            >
                Cancel
            </a>


        </div>


    </form>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>