<?php
session_start(); // Start the session at the beginning of your script

// Check if the user ID is stored in the session
if (!isset($_SESSION['user_id'])) {
    echo "No session found. Please login again.";
    exit; // Stop the script if no session found
} else {
    $id = $_SESSION['user_id']; // Use the ID from the session
}

// Replace the below connection parameters with your actual database details
$dbHost = 'localhost';
$dbName = 'startupBD';
$dbUser = 'root';
$dbPass = '';

// Create connection
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to select the startuper
$sql = "SELECT * FROM startuper WHERE id_startuper = {$id}";
echo $sql;
$result = $conn->query($sql);

// Check if we got a result
if ($result->num_rows > 0) {
    // Fetch the data into $row
    $row = $result->fetch_assoc();
} else {
    echo "0 results";
    exit; // Stop the script if no results found
}
$conn->close();

// Your HTML starts here
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Include Bootstrap CSS -->
    <link href="path_to_bootstrap_css" rel="stylesheet">
    <title>Startuper Profile</title>
    <style>
        /* Set a maximum height for images */
        .profile-img {
            max-height: 200px;
            /* Adjust as needed */
            max-width: auto;
            display: block;
            margin: 0 auto;
            /* Center the image */
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4">Startuper Profile</h1>
        <div class="card mx-auto" style="max-width: 30rem;">
            <!-- Display startuper image with adjusted size -->
            <img class="card-img-top profile-img"
                src="data:image/jpeg;base64,<?php echo base64_encode($row['photo']); ?>" alt="Startuper photo">
            <div class="card-body">
                <h1 class="card-title"><?php echo htmlspecialchars($row['prenom'] . ' ' . $row['nom']); ?></h1>
                <div class="card-text">
                    <h2><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></h2>
                    <h2><strong>Company Name:</strong> <?php echo htmlspecialchars($row['nom_entreprise']); ?></h2>
                    <h2><strong>Company Address:</strong> <?php echo htmlspecialchars($row['adresse_entreprise']); ?>
                    </h2>
                </div>
                <!-- JavaScript to go back to the previous page -->
                <button onclick="window.history.back();" class="btn btn-secondary">Go Back</button>
            </div>
        </div>
    </div>
    <!-- Include Bootstrap JS and dependencies -->
    <script src="path_to_bootstrap_js"></script>
</body>

</html>