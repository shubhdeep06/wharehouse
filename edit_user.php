<?php

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


/* =========================
   EDIT BUTTON CLICKED
   ========================= */

if (isset($_POST['edit'])) {

    $id = $_POST['id'];

}


/* =========================
   UPDATE BUTTON CLICKED
   ========================= */

if (isset($_POST['update'])) {

    $id = $_POST['id'];

    $email = $_POST['email'];
    $name = $_POST['name'];
    $post = $_POST['post'];
    $phon_no = $_POST['phon_no'];


    /* =========================
       GET OLD IMAGE
       ========================= */

    $old_sql = "SELECT profile_image
                FROM users
                WHERE id = '$id'";

    $old_result = mysqli_query($conn, $old_sql);

    $old_row = mysqli_fetch_assoc($old_result);

    $profile_image = $old_row['profile_image'];


    /* =========================
       NEW PROFILE IMAGE
       ========================= */

    if (
        isset($_FILES['profile_image']) &&
        $_FILES['profile_image']['error'] == 0
    ) {

        $image_name = $_FILES['profile_image']['name'];

        $tmp_name = $_FILES['profile_image']['tmp_name'];

        $extension = strtolower(
            pathinfo($image_name, PATHINFO_EXTENSION)
        );


        $allowed = ["jpg", "jpeg", "png", "webp"];


        if (in_array($extension, $allowed)) {


            /* New unique image name */

            $new_image = time() . "_" . basename($image_name);


            /* Image location */

            $upload_path = "images/" . $new_image;


            /* Upload new image */

            if (move_uploaded_file($tmp_name, $upload_path)) {


                /* Delete OLD image */

                if (
                    !empty($profile_image) &&
                    file_exists("images/" . $profile_image)
                ) {

                    unlink("images/" . $profile_image);

                }


                /* Store NEW image name */

                $profile_image = $new_image;

            }

        } else {

            die("Only JPG, JPEG, PNG and WEBP images are allowed.");

        }

    }


    /* =========================
       UPDATE USER
       ========================= */

    $sql = "UPDATE users SET

                email = '$email',
                name = '$name',
                post = '$post',
                phon_no = '$phon_no',
                profile_image = '$profile_image'

            WHERE id = '$id'";


    if (mysqli_query($conn, $sql)) {

        echo "<script>

                alert('User updated successfully');

                window.location.href = 'user.php';

              </script>";

        exit();

    } else {

        die("Update Error: " . mysqli_error($conn));

    }

}


/* =========================
   CHECK ID
   ========================= */

if (!isset($id)) {

    die("User ID not received.");

}


/* =========================
   GET USER DATA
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
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit User</title>

    <link rel="stylesheet" href="edit_user.css">

</head>


<body>


<div class="container">


    <h1>Edit User</h1>

    <p>Update user information</p>


    <form
        action="edit_user.php"
        method="POST"
        enctype="multipart/form-data"
    >


        <!-- USER ID -->

        <input
            type="hidden"
            name="id"
            value="<?php echo $row['id']; ?>"
        >


        <!-- PROFILE PHOTO -->

        <div class="profile-section">


            <?php if (
                !empty($row['profile_image']) &&
                file_exists("images/" . $row['profile_image'])
            ) { ?>

                <img
                    src="images/<?php echo $row['profile_image']; ?>"
                    class="profile-photo"
                >

            <?php } else { ?>

                <div class="no-photo">
                    No Photo
                </div>

            <?php } ?>


            <label>Change Profile Picture</label>


            <input
                type="file"
                name="profile_image"
                accept=".jpg,.jpeg,.png,.webp"
            >

        </div>


        <!-- EMAIL -->

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?php echo $row['email']; ?>"
            required
        >


        <!-- NAME -->

        <label>Name</label>

        <input
            type="text"
            name="name"
            value="<?php echo $row['name']; ?>"
            required
        >


        <!-- POST -->

        <label>Post</label>

        <select name="post" required>

            <option value="Admin"
                <?php
                if ($row['post'] == "Admin") {
                    echo "selected";
                }
                ?>
            >
                Admin
            </option>


            <option value="Manager"
                <?php
                if ($row['post'] == "Manager") {
                    echo "selected";
                }
                ?>
            >
                Manager
            </option>


            <option value="Staff"
                <?php
                if ($row['post'] == "Staff") {
                    echo "selected";
                }
                ?>
            >
                Staff
            </option>

        </select>


        <!-- PHONE -->

        <label>Phone Number</label>

        <input
            type="text"
            name="phon_no"
            value="<?php echo $row['phon_no']; ?>"
            required
        >


        <!-- BUTTONS -->

        <div class="buttons">


            <button
                type="submit"
                name="update"
                class="update-btn"
            >
                Update User
            </button>


            <a
                href="user.php"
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