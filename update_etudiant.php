<html>
    
  <head>
    <link rel="stylesheet" href="style.css">
</head>
  
    <body>
        <form method="POST" action="update_etudiant.php">
            <input type="number" name="id"  placeholder= "matricule" required>
            <input type="text" name="email"  placeholder= "email" required>
            <input type="submit" value= "modifier">
        </form>
  </body>
</html>
<?php
require "connexion.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){ 
$id =$_POST["id"];
$email= $_POST["email"];
$sql= "UPDATE etudiants SET email ='$email' WHERE matricule= '$id'";
if(mysqli_query($connexion,$sql)){
    echo "<br>";
echo "email modifier avec succes";
}else{
    echo "pas modifier";

}}
?>