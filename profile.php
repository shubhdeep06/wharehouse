
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {

    die("Connection Failed: " . mysqli_connect_error());

}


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
   GET USER DETAILS
========================= */

$sql = "SELECT
            id,
            name,
            email,
            phon_no,
            post,
            profile_image

        FROM users

        WHERE id = '$id'";


$result = mysqli_query($conn, $sql);


if (!$result) {

    die("SQL Error: " . mysqli_error($conn));

}


if (mysqli_num_rows($result) == 0) {

    die("User not found.");

}


$row = mysqli_fetch_assoc($result);

?>



<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Profile</title>

    <link rel="stylesheet" href="profile.css">

</head>


<body>


<div class="container">


    <!-- HEADER -->

    <div class="header">

        <a href="setting.php" class="back-btn">
    
            ←
        </a>

        <div>

            <h1>My Profile</h1>

            <p>View your account information</p>

        </div>

    </div>


    <!-- PROFILE CARD -->

    <div class="profile-card">


        <!-- PROFILE PHOTO -->

        <div class="profile-top">

            <?php

            if (
                !empty($row['profile_image']) &&
                file_exists("images/" . $row['profile_image'])
            ) {

            ?>

                <img
                    src="images/<?php echo $row['profile_image']; ?>"
                    class="profile-photo"
                >

            <?php

            } else {

            ?>

                <div class="no-photo">
                    No Photo
                </div>

            <?php

            }

            ?>


            <h2>
                <?php echo $row['name']; ?>
            </h2>

            <p class="post">
                <?php echo $row['post']; ?>
            </p>

        </div>


        <!-- USER INFORMATION -->

        <div class="section">

            <h3>Personal Information</h3>


            <div class="info-row">

                <div>

                    <span class="label">
                        User ID
                    </span>

                    <span class="value">
                        <?php echo $row['id']; ?>
                    </span>

                </div>

            </div>


            <div class="info-row">

                <div>

                    <span class="label">
                        Name
                    </span>

                    <span class="value">
                        <?php echo $row['name']; ?>
                    </span>

                </div>

            </div>


            <div class="info-row">

                <div>

                    <span class="label">
                        Email
                    </span>

                    <span class="value">
                        <?php echo $row['email']; ?>
                    </span>

                </div>

            </div>


            <div class="info-row">

                <div>

                    <span class="label">
                        Phone Number
                    </span>

                    <span class="value">
                        <?php echo $row['phon_no']; ?>
                    </span>

                </div>

            </div>


            <div class="info-row">

                <div>

                    <span class="label">
                        Post
                    </span>

                    <span class="value">
                        <?php echo $row['post']; ?>
                    </span>

                </div>

            </div>


        </div>


        <!-- ACCOUNT INFORMATION -->

        <div class="section">

            <h3>Account Information</h3>

            <div class="account-box">

                <div>

                    <span class="account-title">
                        Role
                    </span>

                    <span class="account-value">
                        <?php echo $row['post']; ?>
                    </span>

                </div>


                <div>

                    <span class="account-title">
                        Account
                    </span>

                    <span class="account-value active">
                        Active
                    </span>

                </div>

            </div>

        </div>


        <!-- EDIT BUTTON -->
                        <form action="edit_user.php" method="POST" style="display:inline;">

        <input
            type="hidden"
            name="id"
            value="<?php echo $row['id']; ?>"
        >

        <button
            type="submit"
            name="edit"
            class="edit-btn"
        >
            Edit
        </button>

                </form>


    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>