<?php
require_once("connexion.php");
require_once("Cycle.php");

$cycle = new Cycle($db);

if(isset($_POST['nom'])) {
    $cycle->create($_POST['nom']);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un cycle</title>
    <link rel="stylesheet" href="test.css">
</head>
<body>

<h2 class="titre">Ajouter un cycle</h2>
    
<form method="POST">
    <label>Nom :</label><br>
    <input placeholder="Exemple: LICENCE " type="text" name="nom" required><br><br>
    <button type="submit">Ajouter</button>
</form>

<a href="index.php">Retour</a>

</body>
</html>