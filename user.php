<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


/* =========================
   SEARCH USERS
   ========================= */

if (isset($_POST['search'])) {

    $search = $_POST['search_text'];

    $sql = "SELECT id, email, name, post, phon_no
            FROM users
            WHERE name LIKE '%$search%'
               OR email LIKE '%$search%'
               OR post LIKE '%$search%'
            ORDER BY id ASC";

} else {

    /* =========================
       SHOW ALL USERS
       ========================= */

    $sql = "SELECT id, email, name, post, phon_no
            FROM users
            ORDER BY id ASC";
}


/* =========================
   EXECUTE QUERY
   ========================= */

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

?>



<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Management</title>

    <link rel="stylesheet" href="users.css">

</head>


<body>


<div class="container">


    <!-- HEADER -->

    <div class="header">

        <div>

            <h1>User Management</h1>

            <p>Manage warehouse users and their information</p>

        </div>


        <a href="forget.php">

            <button class="add-btn">
                + Add User
            </button>

        </a>

    </div>



    <!-- SEARCH -->

    <form action="user.php" method="post" class="search-form">

        <input
            type="text"
            name="search_text"
            placeholder="Search by name, email or post..."
            required
        >

        <button type="submit" name="search">
            Search
        </button>

    </form>



    <!-- USER TABLE -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Email</th>

                    <th>Name</th>

                    <th>Post</th>

                    <th>Phone Number</th>

                    <th>Action</th>

                </tr>

            </thead>


            <tbody>


            <?php

            if (mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_assoc($result)) {

            ?>

                <tr>


                    <!-- ID -->

                    <td>
                        <?php echo $row['id']; ?>
                    </td>


                    <!-- EMAIL -->

                    <td>
                        <?php echo $row['email']; ?>
                    </td>


                    <!-- NAME -->

                    <td>
                        <?php echo $row['name']; ?>
                    </td>


                    <!-- POST -->

                    <td>
                        <?php echo $row['post']; ?>
                    </td>


                    <!-- PHONE -->

                    <td>
                        <?php echo $row['phon_no']; ?>
                    </td>


                    <!-- ACTION -->

                   <td>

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


    <!-- DELETE BUTTON -->
    <form action="delete_user.php" method="POST" style="display:inline;">

        <input
            type="hidden"
            name="id"
            value="<?php echo $row['id']; ?>"
        >

        <button
            type="submit"
            name="delete_page"
            class="delete-btn"
        >
            Delete
        </button>

    </form>

</td>

                </tr>


            <?php

                }

            } else {

            ?>


                <tr>

                    <td colspan="6" class="no-data">

                        No users found

                    </td>

                </tr>


            <?php

            }

            ?>


            </tbody>

        </table>

    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>