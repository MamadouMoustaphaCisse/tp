<html>
    
  <head>
    <link rel="stylesheet" href="style.css">
</head>
 
    <body>
<?php
require "connexion.php";
$sql = "SELECT * FROM niveaux";
$resultat = mysqli_query($connexion,$sql);
?>
<table border="1">
  <tr>
    <th>niveau</th>
    
      
  </tr>
  <?php
  if(mysqli_num_rows($resultat)> 0){
    while($nive=mysqli_fetch_assoc($resultat)){
        ?>
        <tr>
        <td> <?php echo $nive["niveau"];?> </td>
        
       
        <tr>
    <?php
    }
  }
  else {echo "pas de niveau engistrer";}
  ?>
  </body>
  </html>