<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Home</title>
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
                <a href="login.html">Login</a>
                <a href="register.html">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <section class="hero">
        <h2>Find Your New Best Friend</h2>
        <p>Adopt, don't shop! Help a pet find a loving home.</p>
        <div class="hero-buttons">
            <a href="pets.php" class="btn">View Pets</a>
            <?php if(isset($_SESSION['user'])): ?>
                <a href="donate.php" class="btn donate-btn">Donate a Pet</a>
            <?php else: ?>
                <a href="#" class="btn donate-btn" onclick="alert('To donate a pet, please login first.'); window.location.href='login.html?from=donate'; return false;">Donate a Pet</a>
            <?php endif; ?>
        </div>
    </section>
</body>
</html>