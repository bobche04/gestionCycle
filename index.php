<?php 
require_once("connexion.php");
require_once("Cycle.php");

$cycle = new Cycle($db);
$liste = $cycle->read();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des cycles</title>
    <link rel="stylesheet" href="test.css">
</head>
<body>
<h2 class="titre">Liste des cycles</h2><br>
<a href="add.php">
    <button class="btnAdd">Nouveau</button>
</a>
    
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th colspan="2">Action</th>
    </tr>
    
    <?php foreach ($liste as $lt) { ?>
        <tr>
            <td><?= htmlspecialchars($lt ["id"]) ?></td>
            <td><?= htmlspecialchars($lt ["nom"]) ?></td>
            <td>
                <a href="edit.php?id=<?= $lt ['id'] ?>">
                    <button class="btnEdit">Modifier</button> 
                </a>
            </td>
            <td>
                <a href="delete.php?id=<?= $lt['id'] ?>"
                    onclick="return confirm('Supprimer ce cycle ?');">
                    <button class="btnDelete">Supprimer</button> 
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>