<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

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

$projectId = isset($_GET['projectId']) ? intval($_GET['projectId']) : null;
$startuperId = isset($_GET['id']) ? intval($_GET['id']) : null;

if (null === $projectId || null === $startuperId) {
    die('Project ID or Startuper ID not specified.');
}

// Debugging output
echo "Attempting to fetch project with ID: {$projectId} for startuper ID: {$startuperId} <br>";

$sql = 'SELECT titre, description, nombre_actions_a_vendre, prix_action FROM projet WHERE id_projet = ? AND id_startuper = ?';
$stmt = $conn->prepare($sql);

// Check for errors in SQL statement preparation
if (false === $stmt) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

// Bind parameters and execute
$stmt->bind_param('ii', $projectId, $startuperId);
if (!$stmt->execute()) {
    die('Execute failed: ' . htmlspecialchars($stmt->error));
}

$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $project = $result->fetch_assoc();
    // You would typically pass $project to your form here to edit
    echo '<pre>' . print_r($project, true) . '</pre>';
} else {
    die('Project not found or you do not have permission to edit this project.');
}

$stmt->close();
$conn->close();

// Rest of your HTML and form...
?>