<?php
session_start();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="A short description.">
    <meta name="keywords" content="forum, php, mysql">
    <title>PHP-MySQL forum</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>My forum</h1>

<div id="wrapper">

    <div id="menu">

        <div>
            <a class="item" href="/NuclearKitten/index.php">Home</a>
            <a class="item" href="/NuclearKitten/create_topic.php">Create a topic</a>
            <a class="item" href="/NuclearKitten/create_cat.php">Create a category</a>
        </div>

        <div id="userbar">
            <?php
            if (isset($_SESSION['signed_in']) && $_SESSION['signed_in'] === true) {
                echo 'Hello ' . htmlspecialchars($_SESSION['user_name']) .
                     '. Not you? <a href="/NuclearKitten/signout.php">Sign out</a>';
            } else {
                echo '<a href="/NuclearKitten/signin.php">Sign in</a> or <a href="/NuclearKitten/signup.php">create an account</a>.';
            }
            ?>
        </div>

    </div>

    <div id="content">