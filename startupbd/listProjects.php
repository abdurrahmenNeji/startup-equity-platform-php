<?php session_start(); // Start the session at the beginning of your script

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

// Ensure that the necessary session variable is set
if (!isset($_SESSION['user_id'])) {
    die('Session is not set. Please login to access this page.');
}

// Get the startuper ID from the session
$startuperId = $_SESSION['user_id'];

// SQL to fetch projects
$sql = "SELECT id_projet, titre, description, nombre_actions_a_vendre, nombre_actions_vendues, prix_action FROM projet WHERE id_startuper = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $startuperId);
$stmt->execute();
$result = $stmt->get_result();

// Begin the HTML output
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Projects</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .container {
            padding-top: 40px;
        }

        .table-responsive {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="mb-4">Your Projects</h2>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Actions to Sell</th>
                        <th>Actions Sold</th>
                        <th>Price per Action ($)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['id_projet']}</td>
                                    <td>{$row['titre']}</td>
                                    <td>{$row['description']}</td>
                                    <td>{$row['nombre_actions_a_vendre']}</td>
                                    <td>{$row['nombre_actions_vendues']}</td>
                                    <td>" . number_format($row['prix_action'], 2) . "</td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No projects found</td></tr>";
                    }
                    ?>
                    <a href="startuperGererProjets.html"><b>retour</b></a>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
$conn->close();
?>