<html>
  
  <head>
    <link rel="stylesheet" href="style.css">
</head>
 
    <body>
        <form method= "POST" action= "insert_etudiant.php">
            Nom:<input type="text" name="nom" placeholder="nom" required>
            <br>
            Prenom:<input type="text" name="prenom" placeholder="prenom" required>
            <br>
            date_naissance:<input type="date" name="date" placeholder="date_naissance" required>
            <br>
             email:<input type="text" name="email" placeholder="email" required>
             <br>
             filiere_id:<input type="number" name="filiere_id" placeholder="filiere" required>
             <br>
             niveaux_id:<input type="number" name="niveau_id" placeholder="niveau" required>
             <br>
            <input type="submit" value="ajouter">
</form>
</body>
</html>

<?php
require "connexion.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){ 
$nom=$_POST["nom"];
$prenom=$_POST["prenom"];
$date=$_POST["date"];
$email=$_POST["email"];
$filiere=$_POST["filiere_id"];
$niveaux=$_POST["niveau_id"];
$sql="INSERT INTO etudiants (nom,prenom,date,email,filiere_id,niveaux_id) values ('$nom','$prenom','$date','$email','$filiere','$niveaux')";
if(mysqli_query($connexion,$sql)){
    echo "<br>";
    echo "etudiants ajouter avec succes matricule: " .mysqli_insert_id($connexion) ;
}
    else{
        echo "erreur".mysqli_error($connexion);

}
}
?>