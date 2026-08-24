
<?php

session_start();

/* Destroy the current login session */

session_unset();
session_destroy();

/* Redirect to login page */

header("Location: login.php");
exit();

?>

