<?php
// Start the session
session_start();

// Include the database connection
include_once('config.php');

// Check if the form is submitted
if (isset($_POST['submit'])) {
    // Collect form data (username and password)
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Debugging: Check if form data is being passed correctly
    var_dump($_POST); // See what data we are receiving from the form

    // Check if any field is empty
    if (empty($username) || empty($password)) {
        echo "Please fill in all fields";
    } else {
        // If fields are not empty, query the database for the user
        try {
            $sql = "SELECT id, emri, username, email, password, is_admin FROM users WHERE username = :username";
            $selectUser = $conn->prepare($sql);
            $selectUser->bindParam(":username", $username);
            $selectUser->execute();

            // Fetch the user data
            $data = $selectUser->fetch();

            // Debugging: Show the data retrieved from the database
            var_dump($data); // Check the password hash and other user data

            // Check if the user exists
            if ($data == false) {
                echo "User not found";
            } else {
                // Verify the password
                if (password_verify($password, $data['password'])) {
                    // Set session variables if the password is correct
                    $_SESSION['id'] = $data['id'];
                    $_SESSION['username'] = $data['username'];
                    $_SESSION['email'] = $data['email'];
                    $_SESSION['emri'] = $data['emri'];
                    $_SESSION['is_admin'] = $data['is_admin'];

                    // Redirect to the dashboard
                    header('Location: dashboard.php');
                    exit(); // Ensure the script stops here after redirection
                } else {
                    echo "Incorrect password";
                    var_dump($password, $data['password']); // Debug the password comparison
                }
            }
        } catch (PDOException $e) {
            // Handle any database connection errors
            echo "Error: " . $e->getMessage();
        }
    }
}
?>
