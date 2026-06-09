<?php
    // Connexion à la base de données
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "gestion_affectation";

    $conn = mysqli_connect($host, $user, $password, $database);

    if (!$conn) {
        die("Connexion échouée : " . mysqli_connect_error());
    }

    // Récupérer les affectations
    $sql = "SELECT * FROM affectations";
    $result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Affectations</title>
</head>
<body>
    <h1>Liste des Affectations</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Employé</th>
            <th>Poste</th>
            <th>Date</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['employe']; ?></td>
            <td><?php echo $row['poste']; ?></td>
            <td><?php echo $row['date']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="index.php">Retour</a>
</body>
</html>