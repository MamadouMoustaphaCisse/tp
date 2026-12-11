<html>
    
  <head>
    <link rel="stylesheet" href="style.css">
</head>
 
    <body>
        <form method="POST" action="update_filiere.php">
           identifiant: <input type="number" name="id"  placeholder= "id" required>
           <br> 
           nouvelle_filiere:<input type="text" name="nom"  placeholder= "nom_filiere" required>
            <input type="submit" value= "modifier">
        </form>
  </body>
</html>
<?php
require "connexion.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){ 
$id =$_POST["id"];
$filiere= $_POST["nom"];
$sql= "UPDATE etudiants SET nom ='$filiere' WHERE id= '$id'";
if(mysqli_query($connexion,$sql)){
    echo "<br>";
echo "filiere modifier avec succes";
}else{
    echo "pas modifier";

}}
?>