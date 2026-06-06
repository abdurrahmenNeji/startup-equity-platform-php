<?php
session_start(); // Start the session at the beginning of the script

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if the user is already logged in
    if (isset($_SESSION['user_id'])) {
        header("Location: startupMenu.html"); // Redirect to menu if already logged in
        exit();
    }

    // retrieve form data
    $username = $_POST['nomUtilisateur'];
    $password = $_POST['motDePasse'];

    // Database Connection
    $host = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "startupBD";

    // Create connection
    $conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Validate login authentication
    $stmt = $conn->prepare("SELECT id_startuper FROM startuper WHERE pseudo=? AND pwd=?");
    $stmt->bind_param("ss", $username, $password); // 'ss' specifies the variable types => 'string', 'string'
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Login success, fetch associative array
        $startuper = $result->fetch_assoc();

        // Set session variables
        $_SESSION['user_id'] = $startuper['id_startuper'];
        $_SESSION['username'] = $username;

        header("Location: startupMenu.html"); // Redirect to menu page
        $stmt->close();
        $conn->close();
        exit(); // Make sure to exit here
    } else {
        // If login failed, redirect to login page with error
        header("Location: login-startup.html?error=loginfailed");
        $stmt->close();
        $conn->close();
        exit(); // Make sure to exit here
    }
}
?>