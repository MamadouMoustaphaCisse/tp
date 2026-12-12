<html>
  <head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="POST" action=delecte_filiere.php>
    Indentifiant:<input type="number" name="id" placeholder="identifiant" required>
    <br>
    <input type="submit" value=supprimer>
</form>
</body>
  </html>
<?php
    // supprimer_traitement.php
    require "connexion.php";
   if($_SERVER["REQUEST_METHOD"]=="POST"){ 
    $id = $_POST["id"];
 
    $sql = "DELETE FROM niveaux WHERE id = '$id'";
 
    if (mysqli_query($connexion, $sql)) {
        <br>
        echo "niveau supprimer avec succes";
        
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }}
?>
