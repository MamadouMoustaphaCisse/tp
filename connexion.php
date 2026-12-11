<html>
  <head>
    <link rel="stylesheet" href="style.css">
</head>
  </html>
<?php
$serveur = "localhost";
$utilisateur = "root";
$mot_passe = "";
$basse_donnee = "gestion_etudiants";
$connexion=mysqli_connect($serveur, $utilisateur, $mot_passe, $basse_donnee);
 if(!$connexion){
   die ("error connection".musqli_connect_error());

 }else
 {
    echo"connexion reussie";
 }
 