
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$message = "";
$error = "";


/* =========================
   CHECK LOGIN
========================= */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


/* =========================
   GET LOGGED-IN USER ID
========================= */

$id = $_SESSION['user_id'];


/* =========================
   CHANGE PASSWORD
========================= */

if (isset($_POST['change_password'])) {

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];


    /* =========================
       CHECK NEW PASSWORD
    ========================= */

    if ($new_password != $confirm_password) {

        $error = "New password and confirm password do not match.";

    } else {


        /* =========================
           GET CURRENT PASSWORD
        ========================= */

        $sql = "SELECT paas
                FROM users
                WHERE id = '$id'";

        $result = mysqli_query($conn, $sql);


        if (!$result) {

            $error = "SQL Error: " . mysqli_error($conn);

        } elseif (mysqli_num_rows($result) == 0) {

            $error = "User not found.";

        } else {

            $row = mysqli_fetch_assoc($result);


            /* =========================
               CHECK CURRENT PASSWORD
            ========================= */

            if ($current_password != $row['paas']) {

                $error = "Current password is incorrect.";

            } else {


                /* =========================
                   UPDATE PASSWORD
                ========================= */

                $update = "UPDATE users
                           SET paas = '$new_password'
                           WHERE id = '$id'";


                if (mysqli_query($conn, $update)) {

                    $message = "Password changed successfully.";

                } else {

                    $error = "Password update failed.";

                }

            }

        }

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

    <title>Change Password</title>

    <link
        rel="stylesheet"
        href="change_password.css"
    >

</head>


<body>


<div class="container">


    <!-- HEADER -->

    <div class="header">

        <a
            href="settings.php"
            class="back-btn"
        >
            ←
        </a>

        <div>

            <h1>Change Password</h1>

            <p>Update your account password</p>

        </div>

    </div>


    <!-- PASSWORD CARD -->

    <div class="password-card">


        <?php if ($message != "") { ?>

            <div class="success">

                <?php echo $message; ?>

            </div>

        <?php } ?>


        <?php if ($error != "") { ?>

            <div class="error">

                <?php echo $error; ?>

            </div>

        <?php } ?>


        <form
            action="change_password.php"
            method="POST"
        >


            <!-- CURRENT PASSWORD -->

            <label>Current Password</label>

            <input
                type="password"
                name="current_password"
                placeholder="Enter current password"
                required
            >


            <!-- NEW PASSWORD -->

            <label>New Password</label>

            <input
                type="password"
                name="new_password"
                placeholder="Enter new password"
                required
            >


            <!-- CONFIRM PASSWORD -->

            <label>Confirm New Password</label>

            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm new password"
                required
            >


            <!-- BUTTONS -->

            <div class="buttons">

                <button
                    type="submit"
                    name="change_password"
                    class="change-btn"
                >
                    Change Password
                </button>


                <a
                    href="settings.php"
                    class="cancel-btn"
                >
                    Cancel
                </a>

            </div>


        </form>


    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>

