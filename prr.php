<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Eligibility</title>
</head>
<body>

<form action="prr.php" method="post">
    <input type="number" name="age" placeholder="Enter your age">
    <button type="submit" name="submit">Submit</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $age = $_POST['age'];

    if ($age >= 18) {
        echo "You are eligible to vote";
    } else {
        echo "You are not eligible to vote";
    }
}
?>

</body>
</html>