<html>
    
  <head>
    <link rel="stylesheet" href="style.css">
</head>
  
    <body>
        <form method= "POST" action= "insert_filiere.php">
            Nom_filiere:<input type="text" name="nom" placeholder="nom" required>
            <br>
            Ufr:<input type="text" name="ufr" placeholder="ufr" required>
            <br>
             Departement:<input type="text" name="departement" placeholder="departement" required>
             <br>
            <input type="submit" value="ajouter">
</form>
</body>
</html>
<?php
require "connexion.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){ 
$nom=$_POST["nom"];
$ufr=$_POST["ufr"];
$departement=$_POST["departement"];
$sql="INSERT INTO filiere (nom,ufr,departement) values ('$nom','$ufr','$departement')";
if(mysqli_query($connexion,$sql)){
    echo "<br>";
    echo "filiere ajouter avec succes matricule: " .mysqli_insert_id($connexion) ;
}
    else{
        echo "erreur".mysqli_error($connexion);

}
}
?>