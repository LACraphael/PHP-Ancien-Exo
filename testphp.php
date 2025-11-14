
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="style.css"/>
 <table class="table table-dark">
    <tbody>
        <tr>
<?php

$x = 1;

for ($x = 1; $x <= 10; $x++) {

    echo "8x" . $x . "=" . 8*$x . "<br>";
}



?>
</tr>
</tbody>
  </table>

  <!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-3"> 
    <h1>Table de multiplication</h1>        
  <table class="table table-dark">
    <tbody>
      </tr>
        <tr>


          <form action="testphp.php" method="get">
    Entrez un nombre :
    <input type="text" name="nombre" required>
    <input type="submit" value="Envoyer">
</form>

      <?php

      if (isset($_GET['nombre'])){
          $n = $_GET['nombre'];

        for ($x = 1; $x <= 10; $x++) {
            echo "<tr><td>". $x . "x" . $n . "=" . ($x*$_GET['nombre']) . "<td></td>" . "<br>". "</tr></td>";
        }
      }


?>
    </tbody>
  </table>
</div>



</body>
</html>
