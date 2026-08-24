<?php

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


/* =========================
   GET USER ID FROM POST
   ========================= */

if (isset($_POST['delete_page'])) {

    $id = $_POST['id'];

}


/* =========================
   DELETE USER
   ========================= */

if (isset($_POST['confirm_delete'])) {

    $id = $_POST['id'];


    /* GET PROFILE IMAGE BEFORE DELETE */

    $image_sql = "SELECT profile_image
                  FROM users
                  WHERE id = '$id'";

    $image_result = mysqli_query($conn, $image_sql);

    $image_row = mysqli_fetch_assoc($image_result);

    $profile_image = $image_row['profile_image'];


    /* DELETE USER */

    $sql = "DELETE FROM users
            WHERE id = '$id'";


    if (mysqli_query($conn, $sql)) {


        /* DELETE PROFILE IMAGE */

        if (!empty($profile_image)) {

            $image_path = "uploads/" . $profile_image;

            if (file_exists($image_path)) {

                unlink($image_path);

            }

        }


        echo "<script>

                alert('User deleted successfully');

                window.location.href = 'user.php';

              </script>";

        exit();


    } else {

        die("Delete Error: " . mysqli_error($conn));

    }

}


/* =========================
   CHECK USER ID
   ========================= */

if (!isset($id)) {

    die("User ID not received.");

}


/* =========================
   GET USER DETAILS
   ========================= */

$sql = "SELECT

            id,
            email,
            name,
            post,
            phon_no,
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

<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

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

    <title>Delete User</title>

    <link rel="stylesheet" href="delete_user.css">

</head>


<body>


<div class="container">


    <h1>Delete User</h1>

    <p class="subtitle">
        Permanently remove this warehouse user
    </p>


    <div class="user-card">

    <h2>User Information</h2>

    <div class="profile-section">

        <img 
            src="images/<?php echo $row['profile_image']; ?>"
            class="profile-image"
            alt="Profile Picture"
        >

    </div>

    <div class="user-info">


        <!-- USER INFORMATION -->

        <div class="user-info">


            <div class="info-row">

                <span class="label">
                    User ID
                </span>

                <span class="value">
                    <?php echo $row['id']; ?>
                </span>

            </div>


            <div class="info-row">

                <span class="label">
                    Name
                </span>

                <span class="value">
                    <?php echo $row['name']; ?>
                </span>

            </div>


            <div class="info-row">

                <span class="label">
                    Email
                </span>

                <span class="value">
                    <?php echo $row['email']; ?>
                </span>

            </div>


            <div class="info-row">

                <span class="label">
                    Post
                </span>

                <span class="value">
                    <?php echo $row['post']; ?>
                </span>

            </div>


            <div class="info-row">

                <span class="label">
                    Phone Number
                </span>

                <span class="value">
                    <?php echo $row['phon_no']; ?>
                </span>

            </div>


        </div>


        <!-- WARNING -->

        <div class="warning">

            ⚠ Are you sure you want to delete this user?

            <br>

            <span>
                This action cannot be undone.
            </span>

        </div>


        <!-- BUTTONS -->

        <div class="buttons">


            <!-- CANCEL -->

            <form action="user.php" method="POST">

                <button
                    type="submit"
                    class="cancel-btn"
                >
                    Cancel
                </button>

            </form>


            <!-- DELETE -->

            <form
                action="delete_user.php"
                method="POST"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo $row['id']; ?>"
                >


                <button
                    type="submit"
                    name="confirm_delete"
                    class="delete-btn"
                >
                    Delete User
                </button>

            </form>


        </div>


    </div>

</div>


</body>

</html>


<?php

mysqli_close($conn);

?>