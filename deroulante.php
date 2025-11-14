<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deroulante</title>
    <html lang="en" data-bs-theme="dark">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="spinner-border text-danger"></div>
    <select name="menu_destination" >
          <option value="deroulante.php">Activité</option>
          <option value="deroulante.php">Exploitation</option>
          <option value="deroulante.php">Traction</option>
          <option value="deroulante.php">Matériel</option>
          <option value="deroulante.php">Gestion</option>
          <option value="deroulante.php">Voyageurs</option>
          <option value="deroulante.php">Informatique</option>
     </select>
  <table class="table table-dark">
    <thead>
      <tr>
        <th>  
       <?php

require_once('connexion.php');

$stmt = $connexion->prepare("SELECT * FROM activite");
$stmt->setFetchMode(PDO::FETCH_OBJ);
// Les résultats retournés par la requête seront traités en 'mode' objet
$stmt->execute();

// Parcours des enregistrements retournés par la requête : premier, deuxième…
while($enregistrement = $stmt->fetch())

{
  echo '<h1>', $enregistrement->numero, ' ', $enregistrement->libelle,'</h1>';
   
}

?>
   </th>
      </tr>
    </thead>
    </table>


</body>
</html>