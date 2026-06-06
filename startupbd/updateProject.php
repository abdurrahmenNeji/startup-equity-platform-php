<?php
// Replace with your actual database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "startupBD";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to select projects where 'nombre_actions_a_vendre' is not zero
$sql = "SELECT id_projet, titre, description, nombre_actions_a_vendre, nombre_actions_vendues, prix_action, id_startuper FROM projet WHERE nombre_actions_a_vendre != 0";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Start the table and add the header row
    echo "<table border='1'>
    <tr>
    <th>id_projet</th>
    <th>titre</th>
    <th>description</th>
    <th>nombre_actions_a_vendre</th>
    <th>nombre_actions_vendues</th>
    <th>prix_action</th>
    <th>id_startuper</th>
    </tr>";

    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>" . $row["id_projet"] . "</td>
        <td>" . $row["titre"] . "</td>
        <td>" . $row["description"] . "</td>
        <td>" . $row["nombre_actions_a_vendre"] . "</td>
        <td>" . $row["nombre_actions_vendues"] . "</td>
        <td>" . $row["prix_action"] . "</td>
        <td>" . $row["id_startuper"] . "</td>
        </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}
$conn->close();
?>