<?php
session_start(); // Start the session at the beginning of the script

// Connection to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "startupBD";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the venture capitalist ID is stored in the session
if (isset($_SESSION['user_id'])) {
    $capitalRisqueId = $_SESSION['user_id'];
} else {
    // Handle the case where there is no ID set, e.g., redirect to login page
    echo "No session ID found. Redirecting to login page.";
    header("Location: login.php");
    exit;
}

// Fetch the projects the user has invested in
$sql = "SELECT p.id_projet, p.titre, p.description, p.prix_action, c.nombre_actions_achetees 
        FROM projet p 
        JOIN capital_risque_projet c ON p.id_projet = c.id_projet 
        WHERE c.id_capital_risque = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $capitalRisqueId); // Safely bind the venture capitalist ID to the SQL query
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 20px;
        }

        .container {
            max-width: 1200px;
        }

        .table-responsive {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Your Portfolio</h2>
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">ID Projet</th>
                            <th scope="col">Titre</th>
                            <th scope="col">Description</th>
                            <th scope="col">Prix Action</th>
                            <th scope="col">Actions Achetées</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id_projet']); ?></td>
                                <td><?php echo htmlspecialchars($row['titre']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><?php echo htmlspecialchars($row['prix_action']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_actions_achetees']); ?></td>
                                <td>
                                    <a href="editInvestment.php?id=<?php echo $row['id_projet']; ?>"
                                        class="btn btn-primary">Edit</a>

                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>You have not invested in any projects.</p>
        <?php endif; ?>
        <?php $conn->close(); ?>
        <button onclick="goBack()" class="btn btn-primary">Go Back</button>

        <script>
            function goBack() {
                window.history.back();
            }
        </script>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>