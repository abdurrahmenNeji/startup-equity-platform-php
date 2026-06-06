<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die('You are not logged in. Please log in and try again.');
}

// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "startupBD";
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ''; // To store messages to display to the user

// Check if form data has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $projectId = isset($_POST['projectId']) ? (int) $_POST['projectId'] : 0;

    // Prepare the delete statement to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM projet WHERE id_projet = ? AND id_startuper = ?");
    $stmt->bind_param("ii", $projectId, $_SESSION['user_id']); // Bind the project ID and user ID to the statement

    if ($stmt->execute()) { // Execute the prepared statement
        $message = "Project successfully deleted.";
    } else {
        $message = "Error deleting project: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Project</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <h2>Delete a Project</h2>
        <?php if ($message): ?>
            <p class="alert alert-warning"><?php echo $message; ?></p>
        <?php endif; ?>
        <form action="deleteProject.php" method="post">
            <div class="form-group">
                <label for="projectId">Project ID:</label>
                <input type="number" class="form-control" id="projectId" name="projectId" required>
            </div>
            <button type="submit" class="btn btn-danger">Delete Project</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>