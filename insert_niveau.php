<html>
 
  <head>
    <link rel="stylesheet" href="style.css">
</head>
  
    <body>
        <form method= "POST" action= "insert_niveau.php">
            Niveau:<input type="text" name="nom" placeholder="niveau" required>
            
            <input type="submit" value="ajouter">
</form>
</body>
</html>
<?php
require "connexion.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){ 
$niveau=$_POST["nom"];
$sql="INSERT INTO niveaux (niveau) values ('$niveau')";
if(mysqli_query($connexion,$sql)){
    echo "<br>";
    echo "niveau ajouter avec succes matricule: " .mysqli_insert_id($connexion) ;
}
    else{
        echo "erreur".mysqli_error($connexion);

}
}
?>