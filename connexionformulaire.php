
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  

<p class="text-danger">


<?php

// Connexion au serveur

try {

  $dns = 'mysql:host=localhost;dbname=dbformulaire'; // dbname : nom de la base
  $utilisateur = 'root'; // root sur vos postes
  $motDePasse = ''; // pas de mot de passe sur vos postes
  $connexion = new PDO( $dns, $utilisateur, $motDePasse );
  echo "Connexion à MySQL réussie ";

} catch (Exception $e) {
  echo "Connexion à MySQL impossible : ", $e->getMessage();

  die();

}

?>
</p>
</body>
</html>

 