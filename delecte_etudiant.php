<html>
  <head>
    <link rel="stylesheet" href="style.css">
</head>
<form method="POST" action=delecte_etudiant.php>
    Indentifiant:<input type="number" name="id" placeholder="identifiant" required>
    <br>
    <input type="submit" value=supprimer>
</form>
  </html>
<?php
    // supprimer_traitement.php
    require "connexion.php";
 if($_SERVER["REQUEST_METHOD"]=="POST"){ 
    $id = $_POST["id"];
 
    $sql = "DELETE FROM etudiants WHERE matricule = '$id'";
 
    if (mysqli_query($connexion, $sql)) {
      echo "etudiant supprimer avec succes";
        exit;
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }}
?>
