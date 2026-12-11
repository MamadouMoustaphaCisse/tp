<html>
  
  <head>
    <link rel="stylesheet" href="style.css">
</head>
  
    <body>
<?php
require "connexion.php";
$sql = "SELECT * FROM etudiants";
$resultat = mysqli_query($connexion,$sql);
?>
<table border="1">
  <tr>
    <th>nom</th>
    <th>prenom</th>
    <th>date</th>
      <th>email</th>
  </tr>
  <?php
  if(mysqli_num_rows($resultat)> 0){
    while($etu=mysqli_fetch_assoc($resultat)){
        ?>
        <tr>
        <td> <?php echo $etu["nom"];?> </td>
        <td> <?php echo $etu["prenom"];?> </td>
        <td> <?php echo $etu["date"];?> </td>
         <td> <?php echo $etu["email"];?> </td>
        <tr>
    <?php
    }
  }
  else {echo "pas d'etudiant engistrer";}
  ?>
  </body>
  </html>