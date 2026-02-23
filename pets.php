<?php
include 'db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Pets - Pet Home</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .pet-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .pet-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .pet-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .pet-info {
            padding: 15px;
        }
        .pet-info h3 {
            margin-top: 0;
            color: #ff6f61;
        }
        .pet-info p {
            margin: 8px 0;
            color: #555;
        }
        .adopt-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background: #ff6f61;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
        }
        .adopt-btn:hover {
            background: #ff4a3d;
        }
        .login-prompt {
            color: #ff6f61;
            font-weight: bold;
            margin-top: 15px;
        }
        .page-title {
            text-align: center;
            margin: 20px 0;
            color: #ff6f61;
        }
    </style>
</head>
<body>
    <header>
        <h1>Pet Home</h1>
        <nav>
            <a href="main.php">Home</a>
            <?php if(isset($_SESSION['user'])): ?>
                <a href="donate.html">Donate a Pet</a>
                <a href="logout.php">Logout (<?php echo $_SESSION['user']; ?>)</a>
            <?php else: ?>
                <a href="login.html">Login</a>
                <a href="register.html">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <h1 class="page-title">Available Pets</h1>

    <div class="pet-grid">
        <?php
        $sql = "SELECT * FROM pets WHERE adopted = 0"; // Show only available pets
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='pet-card'>";
                echo "<img src='" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "' class='pet-image'>";
                echo "<div class='pet-info'>";
                echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                echo "<p><strong>Breed:</strong> " . htmlspecialchars($row['breed']) . "</p>";
                echo "<p><strong>Age:</strong> " . htmlspecialchars($row['age']) . " years</p>";
                
                if(isset($_SESSION['user'])) {
                    echo "<a href='adopt.php?pet_id=" . $row['id'] . "' class='adopt-btn'>Adopt Me</a>";
                } else {
                    echo "<p class='login-prompt'><a href='login.html'>Login to adopt</a></p>";
                }
                
                echo "</div></div>";
            }
        } else {
            echo "<p style='text-align:center; width:100%;'>No pets available for adoption.</p>";
        }
        ?>
    </div>

    <script>
        function adoptPet(petId) {
            if(confirm("Are you sure you want to adopt this pet?")) {
                window.location.href = "adopt.php?pet_id=" + petId;
            }
        }
    </script>
</body>
</html>