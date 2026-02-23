<?php
session_start();

// 1. Check login (simple redirect)
if (!isset($_SESSION['user'])) {
    $_SESSION['redirect'] = 'donate.php';
    header("Location: login.php?message=To donate a pet and help them find a loving forever home, please sign in to your account.");
    exit();
}

include 'db.php';

// 2. Handle form submission
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic validation
    $name = trim($_POST['name']);
    $breed = trim($_POST['breed']);
    $age = (int)$_POST['age'];
    
    // Simple file upload
    if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $upload_dir = 'uploads/';
            $file_name = uniqid() . '_' . basename($_FILES['image']['name']);
            $target = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                // Insert into database
                $stmt = $conn->prepare("INSERT INTO pets (name, breed, age, image) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssis", $name, $breed, $age, $target);
                
                if ($stmt->execute()) {
                    header("Location: pets.php?donated=1");
                    exit();
                }
            }
        }
        $error = "Invalid image file (only JPG/PNG/GIF allowed)";
    } else {
        $error = "Please select a pet photo";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donate a Pet</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'nav.php'; ?>
    
    <main class="container">
        <h1>Donate a Pet</h1>
        
        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Pet Name: <input type="text" name="name" required></label>
            <label>Breed: <input type="text" name="breed" required></label>
            <label>Age: <input type="number" name="age" min="0" required></label>
            <label>Photo: <input type="file" name="image" accept="image/*" required></label>
            <button type="submit">Submit</button>
        </form>
    </main>
</body>
</html>