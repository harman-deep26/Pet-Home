<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Pet Home' ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Welcome to Pet Home</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="pets.php">Available Pets</a>
            <?php if(isset($_SESSION['user'])): ?>
                <a href="donate.php">Donate a Pet</a>
                <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['user']) ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>