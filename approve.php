<?php 
// Include database connection
include_once('config.php');

// The booking ID is passed in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Step 1: Check if the `is_approved` column exists
        $checkColumnQuery = "SHOW COLUMNS FROM bookings LIKE 'is_approved'";
        $columnCheck = $conn->prepare($checkColumnQuery);
        $columnCheck->execute();

        // If the column doesn't exist, add it
        if ($columnCheck->rowCount() == 0) {
            // Add the `is_approved` column if it does not exist
            $addColumnQuery = "ALTER TABLE bookings ADD COLUMN is_approved TINYINT(1) DEFAULT 0";
            $conn->exec($addColumnQuery);
            echo "Column 'is_approved' added to the bookings table.<br>";
        }

        // Step 2: Update the `is_approved` column for the given booking ID
        $sql = "UPDATE bookings SET is_approved = 1 WHERE id = :id";
        $prep = $conn->prepare($sql);
        $prep->bindParam(':id', $id, PDO::PARAM_INT);
        $prep->execute();

        // Redirect to the list of movies or another page
        header("Location: list_movies.php");
        exit();
    } catch (PDOException $e) {
        // Handle any errors
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Error: No booking ID provided.";
}
?>