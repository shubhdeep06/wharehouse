<?php

session_start();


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


$message = "";


/* =========================
   LOGIN
========================= */

if (isset($_POST['login'])) {

    $id = $_POST['id'];

    $password = $_POST['paas'];


    /* =========================
       SEARCH USER BY ID
    ========================= */

    $sql = "SELECT id, email, name, paas, post
            FROM users
            WHERE id='$id'";

    $result = mysqli_query($conn, $sql);


    /* CHECK SQL ERROR */

    if (!$result) {

        die("SQL Error: " . mysqli_error($conn));

    }


    /* =========================
       CHECK USER
    ========================= */

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);


        /* =========================
           CHECK PASSWORD
        ========================= */

        if ($password == $row['paas']) {


            /* =========================
               CREATE SESSION
            ========================= */

            $_SESSION['user_id'] = $row['id'];

            $_SESSION['email'] = $row['email'];

            $_SESSION['name'] = $row['name'];

            $_SESSION['post'] = $row['post'];

            $_SESSION['user_name'] = $row['name'];

            $_SESSION['user_post'] = $row['post'];


            /* =========================
               ROLE BASED LOGIN
            ========================= */

            if ($row['post'] == "Admin") {

                header("Location: dash_adminn.php");
                exit();

            }


            elseif ($row['post'] == "Manager") {

                header("Location: dash_manager.php");
                exit();

            }


            elseif ($row['post'] == "Staff") {

                header("Location: dash_staff.php");
                exit();

            }


            else {

                $message = "Invalid user role.";

            }

        }


        else {

            $message = "Incorrect password.";

        }

    }


    else {

        $message = "Employee ID not found.";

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

    <title>Warehouse Management - Login</title>

    <link
        rel="stylesheet"
        href="login.css"
    >

</head>


<body>


<div class="login-container">


    <div class="login-box">


        <h1>Warehouse Management</h1>


        <p class="subtitle">
            Login to your account
        </p>


        <?php

        if ($message != "") {

        ?>

            <div class="error">

                <?php echo $message; ?>

            </div>

        <?php

        }

        ?>


        <form
            action="login.php"
            method="POST"
        >


            <!-- EMPLOYEE ID -->

            <label>
                Employee ID
            </label>


            <input
                type="number"
                name="id"
                placeholder="Enter Employee ID"
                required
            >


            <!-- PASSWORD -->

            <label>
                Password
            </label>


            <input
                type="password"
                name="paas"
                placeholder="Enter Password"
                required
            >


            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                name="login"
            >

                Login

            </button>


        </form>


    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>

