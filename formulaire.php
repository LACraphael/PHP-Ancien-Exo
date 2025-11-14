<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <div class="container mt-4">
        <h3 class="text-primary">Formulaire donnée</h3>
        <form action="formulaire.php" method="post">
            <div class="mb-3">
                Nom : <input type="text" name="nom"> <br> 
            </div>
            <div class="mb-3">
                Prénom : <input type="text" name="prenom">
            </div>
            <div class="mb-3">
                Adresse : <input type="text" name="adresse">
                <input type="submit" name="ok"s class="btn btn-primary" value="Ajouter">
            </div>
        </form>
    </div>

    <?php
    if (isset($_POST["ok"])) {
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];
        $adresse = $_POST["adresse"];

        require_once("connexionformulaire.php");
        $stmt=$connexion->prepare("INSERT INTO formulaire (nom, prenom, adresse) VALUES (:nom, :prenom, :adresse)");
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindValue(':adresse', $adresse, PDO::PARAM_STR);
        $nblignes = $stmt->execute();
        echo $nblignes."ligne(s) insérée(s).<br>";
        }
?>
</body>
</html>