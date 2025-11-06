<?php
$host = "127.0.0.1";
$database_name = "app-database";

$bdd = new PDO("mysql:host=$host;dbname=$database_name", "root", "root");

$isSuccessful = false;
// insert
if (
    isset($_POST["titre"]) && 
    isset($_POST["auteur"])
  

    ){ 

  
      
// Je prépare la requête
$request = $bdd->prepare("INSERT INTO User (email,password) VALUES (?,?)");

// Je l'execute
$isSuccessful = $request->execute([ 
    $_POST['titre'],
    $_POST['auteur']
   
]);
 } 
var_dump($isSuccessful)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="inscription.php" method="POST">
        <input type="text" name="titre" placeholder="email" required>
        <input type="password" name="auteur" placeholder="password" required><br>
     
        <button>ajout</button>

    </form>
    <?php if($isSuccessful == true):?>
        <p>Ajout a la table d'un utilisateur !</p>
       <?php endif ?>

</body>
</html>

