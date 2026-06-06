<?php session_start(); // Start the session at the beginning of your script

// Ensure that the necessary session variables are set
if (!isset($_SESSION['user_id'])) {
    echo "Session not set. Please return to the dashboard and try again.";

    exit; // Stop the script if session variables are not set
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

// Retrieve startuper ID and project ID from the session
$startuperId = $_SESSION['user_id'];
$projectId = $_GET['projectId'];


// Initialize project variable
$project = [
    'titre' => '',
    'description' => '',
    'nombre_actions_a_vendre' => '',
    'prix_action' => ''
];

// Fetch the project details
$sql = "SELECT titre, description, nombre_actions_a_vendre, prix_action FROM projet WHERE id_projet = ? AND id_startuper = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $projectId, $startuperId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $project = $result->fetch_assoc();
} else {
    echo "Project not found or you do not have permission to edit this project.";
    $stmt->close();
    $conn->close();
    exit; // Stop the script if no project is found.
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 5rem;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 600px;
        }

        .card {
            margin-bottom: 2rem;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
        <a class="navbar-brand" href="#">Startup Dashboard</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse"
            aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Home</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <div class="card-header">
                Edit Project Details
            </div>
            <div class="card-body">
                <form action="updateProject.php" method="post">
                    <input type="hidden" name="id_projet" value="<?php echo htmlspecialchars($projectId); ?>">
                    <input type="hidden" name="id_startuper" value="<?php echo htmlspecialchars($startuperId); ?>">

                    <div class="form-group">
                        <label for="titre">Project Title</label>
                        <input type="text" class="form-control" id="titre" name="titre"
                            value="<?php echo htmlspecialchars($project['titre']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Project Description</label>
                        <textarea class="form-control" id="description" name="description"
                            required><?php echo htmlspecialchars($project['description']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="nombre_actions_a_vendre">Number of Actions to Sell</label>
                        <input type="number" class="form-control" id="nombre_actions_a_vendre"
                            name="nombre_actions_a_vendre"
                            value="<?php echo htmlspecialchars($project['nombre_actions_a_vendre']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="prix_action">Price per Action</label>
                        <input type="text" class="form-control" id="prix_action" name="prix_action"
                            value="<?php echo htmlspecialchars($project['prix_action']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Project</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>