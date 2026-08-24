<?php

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $email = $_POST['email'];
    $paas = $_POST['paas'];
    $name = $_POST['name'];
    $post = $_POST['post'];
    $phon_no = $_POST['phon_no'];


    /* =========================
       PROFILE IMAGE
       ========================= */

    $profile_image = "";

    if (isset($_FILES['profile_image']) &&
        $_FILES['profile_image']['error'] == 0) {

        $image_name = $_FILES['profile_image']['name'];

        $tmp_name = $_FILES['profile_image']['tmp_name'];

        $extension = strtolower(
            pathinfo($image_name, PATHINFO_EXTENSION)
        );


        /* Allowed image types */

        $allowed = ["jpg", "jpeg", "png", "webp"];


        if (in_array($extension, $allowed)) {

            /* Create unique filename */

            $profile_image =
                time() . "_" . basename($image_name);


            /* Upload location */

           $upload_path = "images/" . $profile_image;


            move_uploaded_file(
                $tmp_name,
                $upload_path
            );

        } else {

            die("Only JPG, JPEG, PNG and WEBP images are allowed.");

        }

    }


    /* =========================
       INSERT USER
       ========================= */

    $sql = "INSERT INTO users
            (id, email, paas, name, post, phon_no, profile_image)

            VALUES
            ('$id',
             '$email',
             '$paas',
             '$name',
             '$post',
             '$phon_no',
             '$profile_image')";


    if (mysqli_query($conn, $sql)) {

        echo "<script>

                alert('User added successfully');

                

              </script>";

        exit();

    } else {

        echo "Error: " . mysqli_error($conn);

    }

}


mysqli_close($conn);

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <link rel="stylesheet" href="index.css">

    <title>Add User</title>

</head>


<body>


<div class="main">

    <h2>Add New User</h2>


    <form
        action="forget.php"
        method="POST"
        enctype="multipart/form-data"
    >


        <!-- ID -->

        <input
            type="text"
            name="id"
            placeholder="Enter ID"
            required
        >


        <!-- EMAIL -->

        <input
            type="email"
            name="email"
            placeholder="Enter Email"
            required
        >


        <!-- PASSWORD -->

        <input
            type="password"
            name="paas"
            placeholder="Enter Password"
            required
        >


        <!-- NAME -->

        <input
            type="text"
            name="name"
            placeholder="Enter Name"
            required
        >


        <!-- POST -->

        <select
            name="post"
            id="post"
            required
        >

            <option value="">
                -- Select Post --
            </option>

            <option value="Admin">
                Admin
            </option>

            <option value="Manager">
                Manager
            </option>

            <option value="Staff">
                Staff
            </option>

        </select>


        <!-- PHONE -->

        <input
            type="text"
            name="phon_no"
            placeholder="Enter Phone Number"
            required
        >


        <!-- PROFILE IMAGE -->

        <label class="image-label">
            Profile Picture
        </label>

        <input
            type="file"
            name="profile_image"
            accept=".jpg,.jpeg,.png,.webp"
        >


        <!-- SUBMIT -->

        <button type="submit">
            Add User
        </button>


    </form>

</div>


</body>

</html>