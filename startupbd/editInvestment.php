<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "startupBD";
$capitalRisqueId = $_SESSION['user_id'];

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve project details
if (isset($_GET['id'])) {
    $projectId = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT p.id_projet, p.titre, p.description, p.prix_action, p.nombre_actions_a_vendre, p.nombre_actions_vendues, c.nombre_actions_achetees 
            FROM projet p 
            JOIN capital_risque_projet c ON p.id_projet = c.id_projet
            WHERE p.id_projet = ? AND c.id_capital_risque = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $projectId, $capitalRisqueId);
    $stmt->execute();
    $result = $stmt->get_result();
    $project = $result->fetch_assoc();
    $stmt->close();
} else {
    header("Location: managePortfolio.php");
    exit;
}

// Handle form submission to update investment details
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $newShares = intval($_POST['shares']);
    $projectId = $conn->real_escape_string($_POST['project_id']);

    // Update the number of shares in the investment
    $sql = "UPDATE capital_risque_projet SET nombre_actions_achetees = ? WHERE id_projet = ? AND id_capital_risque = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $newShares, $projectId, $capitalRisqueId);
    if ($stmt->execute()) {
        $stmt->close();
        // Redirect back to the portfolio management page after successful update
        header("Location: managePortfolio.php");
        exit;
    } else {
        $message = "Failed to update investment.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Investment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 20px;
        }

        .container {
            max-width: 1200px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Edit Investment for <?php echo htmlspecialchars($project['titre']); ?></h2>
        <div>
            <p><strong>Description:</strong> <?php echo htmlspecialchars($project['description']); ?></p>
            <p><strong>Price per Share:</strong> <?php echo htmlspecialchars($project['prix_action']); ?></p>
            <p><strong>Total Shares Available:</strong>
                <?php echo htmlspecialchars($project['nombre_actions_a_vendre']); ?></p>
            <p><strong>Total Shares Sold:</strong> <?php echo htmlspecialchars($project['nombre_actions_vendues']); ?>
            </p>
            <p><strong>Your Shares:</strong> <?php echo htmlspecialchars($project['nombre_actions_achetees']); ?></p>
        </div>
        <form method="post" action="">
            <div class="mb-3">
                <label for="shares" class="form-label">Update Number of Shares:</label>
                <input type="number" class="form-control" id="shares" name="shares"
                    value="<?php echo $project['nombre_actions_achetees']; ?>" required>
                <input type="hidden" name="project_id" value="<?php echo $projectId; ?>">
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update Investment</button>
        </form>
        <?php if (!empty($message))
            echo "<p>$message</p>"; ?>
            <br>
        <button onclick="goBack()" class="btn btn-primary">Go Back</button>

        <script>
            function goBack() {
                window.history.back();
            }
        </script>
    </div>
</body>

</html>