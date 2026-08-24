<?php

session_start();

/* CHECK LOGIN */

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

    <title>Settings</title>

    <link rel="stylesheet" href="setting.css">

</head>

<body>

<div class="settings-container">


    <!-- HEADING -->

    <div class="heading">

        <h1>⚙️ Settings</h1>

    </div>


    <!-- BACK BUTTON -->

    <button
        class="back-btn"
        onclick="goDashboard()"
    >

        ← Back to Dashboard

    </button>


    <!-- MY PROFILE -->

    <div class="setting-box">

        <div class="setting-left">

            <div class="icon">
                👤
            </div>

            <span>My Profile</span>

        </div>


        <a
            href="profile.php"
            class="open-btn"
        >

            Open

        </a>

    </div>


    <!-- CHANGE PASSWORD -->

    <div class="setting-box">

        <div class="setting-left">

            <div class="icon">
                🔒
            </div>

            <span>Change Password</span>

        </div>


        <button
            class="open-btn"
            onclick="openPassword()"
        >

            Open

        </button>

    </div>


    <!-- DARK MODE -->

    <div class="setting-box">

        <div class="setting-left">

            <div class="icon">
                🌙
            </div>

            <span>Dark Mode</span>

        </div>


        <label class="switch">

            <input
                type="checkbox"
                id="darkMode"
                onchange="darkMode()"
            >

            <span class="slider"></span>

        </label>

    </div>


    <!-- ABOUT -->

    <div class="setting-box">

        <div class="setting-left">

            <div class="icon">
                ℹ️
            </div>

            <span>About</span>

        </div>


        <button
            class="open-btn"
            onclick="openAbout()"
        >

            Open

        </button>

    </div>


    <!-- LOGOUT -->

    <div class="setting-box">

        <div class="setting-left">

            <div class="icon">
                🚪
            </div>

            <span>Logout</span>

        </div>


        <button
            class="logout-btn"
            onclick="logout()"
        >

            Logout

        </button>

    </div>


</div>


<script src="setting.js"></script>

</body>

</html>
