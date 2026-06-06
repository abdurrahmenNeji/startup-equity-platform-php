<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register as a Startuper</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.html">Startup Equity Platform</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="how-it-works.html">How It Works</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">FAQ</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <br>
    <br>
    <h1>Bonjour Startuppeur</h1>
    <?php

    $servername = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'startupBD';

    try {
        $dbco = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //$sth prepare
        $sth = $dbco->prepare("INSERT INTO startuper (nom, prenom, CIN, email, nom_entreprise, adresse_entreprise, numero_registre_commerce, pseudo, pwd, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");


        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $CIN = $_POST['cin'];
        $email = $_POST['email'];
        $nom_entreprise = $_POST['nomEntreprise'];
        $adresse_entreprise = $_POST['adresseEntreprise'];
        $numero_registre_commerce = $_POST['numeroRegistreCommerce'];
        $pseudo = $_POST['nomUtilisateur'];
        $pwd = $_POST['motDePasse'];


        if (isset($_FILES['photoIdentite']) && $_FILES['photoIdentite']['error'] == UPLOAD_ERR_OK) {
            $photo = file_get_contents($_FILES['photoIdentite']['tmp_name']);
        } else {
            $photo = null;
        }







        $sth->execute([$nom, $prenom, $CIN, $email, $nom_entreprise, $adresse_entreprise, $numero_registre_commerce, $pseudo, $pwd, $photo]);

        echo "Nouveau Startuper est ajouté(e)!";
    } catch (PDOException $e) {
        echo "Erreur : quelque chose s'est mal passé, veuillez revenir au menu principal";
    }
    ?>

    <div class="row mt-4">
        <div class="col-md-8 offset-md-2 text-center">
            <p>if you already have an account? <a href="login-startup.html">Log in here</a>.</p>
        </div>
    </div>
    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            &copy; Neji Abdurrahmen 2024
        </div>
    </footer>

    <!-- Bootstrap JS, Popper.js, and jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


</body>

</html>