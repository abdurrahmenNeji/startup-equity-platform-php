<?php session_start(); // Start the session at the beginning of the script

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if user is logged in and id_startuper is set in the session
    if (!isset($_SESSION['user_id'])) {
        echo "Please log in to continue.";
        exit; // Terminate further execution if the session variable isn't set
    }

    // Retrieve form data
    $titre = $_POST['projectTitle'];
    $description = $_POST['projectDescription'];
    $nombre_actions_a_vendre = $_POST['sharesNumber'];
    $prix_action = $_POST['shareValue'];

    // Retrieve startuper ID from the session
    $id_startuper = $_SESSION['user_id'];

    // Database connection parameters
    $servername = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'startupBD';

    try {
        // Establish database connection using PDO
        $dbco = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare the INSERT statement
        $sth = $dbco->prepare("INSERT INTO projet (titre, description, nombre_actions_a_vendre, prix_action, id_startuper) 
                                VALUES (:titre, :description, :nombre_actions_a_vendre, :prix_action, :id_startuper)");

        // Bind parameters to statement variables
        $sth->bindParam(':titre', $titre);
        $sth->bindParam(':description', $description);
        $sth->bindParam(':nombre_actions_a_vendre', $nombre_actions_a_vendre);
        $sth->bindParam(':prix_action', $prix_action);
        $sth->bindParam(':id_startuper', $id_startuper);

        // Execute the statement
        $sth->execute();

        echo "Le projet a été ajouté avec succès!";
        header("Location: startupMenu.html");
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>