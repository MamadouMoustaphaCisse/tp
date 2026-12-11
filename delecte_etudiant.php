<html>
  <head>
    <link rel="stylesheet" href="style.css">
</head>
  </html>
<?php
    // supprimer_traitement.php
    require "connexion.php";
  require "connexion.php";
    $id = $_GET["id"];
 
    $sql = "DELETE FROM etudiants WHERE matricule = '$id'";
 
    if (mysqli_query($connexion, $sql)) {
        header("Location: select_etudiant.php");
        exit;
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>
