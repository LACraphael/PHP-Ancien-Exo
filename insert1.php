<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'activités</title>
</head>
<body>
    <form action="insert1.php" method="post">
        Numéro : <input type text="text" name="numero"> <br> 
        Activité : <input type text="text" name="activite"> <br/>
        <input type="submit" bame="ok" value="Ajouter">
    </form>

<?php

    if (isset($_POST["ok"])) {
        $numero = $_POST["numero"];
        $activite = $_POST["activite"];

        require_once("connexion.php");
        $stmt=$connexion->prepare("INSERT INTO activite(numero,libelle) VALUES(:numero,:activite);");
        $stmt->bindValue(':numero', $numero,PDO::PARAM_INT); 
        $stmt->bindValue(':activite', $activite, PDO::PARAM_STR);
        $nblignes = $stmt->execute();
        echo $nblignes."ligne(s) insérée(s).<br>";

        }


?>



</body>
</html>