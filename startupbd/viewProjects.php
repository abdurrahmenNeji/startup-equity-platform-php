<?php
session_start();

// Connection to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "startupBD";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$searchTerm = '';
$message = '';

// Assuming capital_risque_id is stored in a session when they log in
$capitalRisqueId = $_SESSION['user_id'] ?? null;


// Handle search
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $searchTerm = $conn->real_escape_string($_POST['search']);
}

// Handle purchase
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['buy']) && $capitalRisqueId) {
    $projectId = $conn->real_escape_string($_POST['project_id']);
    $quantityToBuy = intval($_POST['quantity']);

    // Transaction for purchasing shares
    $conn->begin_transaction();
    try {
        $checkSql = $conn->prepare("SELECT nombre_actions_a_vendre FROM projet WHERE id_projet = ?");
        $checkSql->bind_param("i", $projectId);
        $checkSql->execute();
        $result = $checkSql->get_result();
        $row = $result->fetch_assoc();

        if ($row && $row["nombre_actions_a_vendre"] >= $quantityToBuy) {
            // Update project table
            $updateSql = $conn->prepare("UPDATE projet SET nombre_actions_a_vendre = nombre_actions_a_vendre - ?, nombre_actions_vendues = nombre_actions_vendues + ? WHERE id_projet = ?");
            $updateSql->bind_param("iii", $quantityToBuy, $quantityToBuy, $projectId);
            $updateSql->execute();

            // Update or insert into capital_risque_projet
            $updateInvestmentSql = $conn->prepare("INSERT INTO capital_risque_projet (id_capital_risque, id_projet, nombre_actions_achetees) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE nombre_actions_achetees = nombre_actions_achetees + ?");
            $updateInvestmentSql->bind_param("iiii", $capitalRisqueId, $projectId, $quantityToBuy, $quantityToBuy);
            $updateInvestmentSql->execute();

            $conn->commit();
            $message = "Purchase successful!";
        } else {
            throw new Exception("Not enough shares available.");
        }
    } catch (Exception $e) {
        $conn->rollback();
        $message = $e->getMessage();
    } finally {
        $checkSql->close();
        $updateSql->close();
        $updateInvestmentSql->close();
    }

    // Redirect to prevent resubmission
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Projects</title>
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
        <!-- Search form -->
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
                    class="input-group mb-3">
                    <input type="text" name="search" class="form-control" placeholder="Search by description"
                        value="<?php echo $searchTerm ?? ''; ?>">
                    <button class="btn btn-outline-secondary" type="submit" id="button-search">Search</button>
                </form>
            </div>
        </div>

        <?php
        // PHP to handle the search and display the results
        // Assume $conn is a mysqli connection object already connected to the database
        
        // Search projects
        $searchTerm = $_POST['search'] ?? '';
        $searchTerm = $conn->real_escape_string($searchTerm);
        $sql = "SELECT id_projet, titre, description, nombre_actions_a_vendre, prix_action FROM projet WHERE description LIKE '%$searchTerm%' AND nombre_actions_a_vendre > 0";
        $result = $conn->query($sql);

        // Handling the purchase
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy'])) {
            $projectId = $conn->real_escape_string($_POST['project_id']);
            $quantityToBuy = $conn->real_escape_string($_POST['quantity']);

            // Your purchase handling code goes here
            // Remember to use prepared statements to avoid SQL injection
        
            // Redirect to the same page to avoid form resubmission
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }
        ?>

        <!-- Display the results in a table -->
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">ID Projet</th>
                            <th scope="col">Titre</th>
                            <th scope="col">Description</th>
                            <th scope="col">Actions à vendre</th>
                            <th scope="col">Prix Action</th>
                            <th scope="col">Acheter</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id_projet']); ?></td>
                                <td><?php echo htmlspecialchars($row['titre']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_actions_a_vendre']); ?></td>
                                <td><?php echo htmlspecialchars($row['prix_action']); ?></td>
                                <td>
                                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                        <input type="number" name="quantity" min="1"
                                            max="<?php echo $row['nombre_actions_a_vendre']; ?>" required>
                                        <input type="hidden" name="project_id" value="<?php echo $row['id_projet']; ?>">
                                        <button type="submit" name="buy" class="btn btn-primary">Acheter</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No projects found.</p>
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