<html>

  <head>
    <link rel="stylesheet" href="style.css">
</head>

    <body>
<?php
require "connexion.php";
$sql = "SELECT * FROM filiere";
$resultat = mysqli_query($connexion,$sql);
?>
<table border="1">
  <tr>
    <th>nom</th>
    <th>ufr</th>
    <th>departement</th>
      
  </tr>
  <?php
  if(mysqli_num_rows($resultat)> 0){
    while($fili=mysqli_fetch_assoc($resultat)){
        ?>
        <tr>
        <td> <?php echo $fili["nom"];?> </td>
        <td> <?php echo $fili["ufr"];?> </td>
        <td> <?php echo $fili["departement"];?> </td>
       
        <tr>
    <?php
    }
  }
  else {echo "pas de filiere engistrer";}
  ?>
  </body>
  </html>