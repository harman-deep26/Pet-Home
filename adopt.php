<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    echo "You must be logged in to adopt a pet. <a href='login.html'>Login here</a>";
    exit();
}

if (isset($_GET['pet_id'])) {
    $pet_id = $_GET['pet_id'];

    // Update pet status to adopted
    $sql = "UPDATE pets SET adopted = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $pet_id);
    if ($stmt->execute()) {
        echo "<h2>Congratulations! You have adopted the pet.</h2>";
        echo "<p><a href='pets.php'>Back to Available Pets</a></p>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid adoption request.";
}
?>
