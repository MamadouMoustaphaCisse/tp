<html>
  
  <head>
    <link rel="stylesheet" href="style.css">
</head>

    <body>
        <form method="POST" action="update_niveau.php">
           identifiant: <input type="number" name="id"  placeholder= "id" required>
           <br> 
           nouvelle_niveau:<input type="text" name="nom"  placeholder= "niveau" required>
            <input type="submit" value= "modifier">
        </form>
  </body>
</html>
<?php
require "connexion.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){ 
$id =$_POST["id"];
$niveau= $_POST["nom"];
$sql= "UPDATE niveaux SET niveau ='$niveau' WHERE id= '$id'";
if(mysqli_query($connexion,$sql)){
    echo "<br>";
echo "niveau modifier avec succes";
}else{
    echo "pas modifier";

}}
?>