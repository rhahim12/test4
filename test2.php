<?php
$host = "127.0.0.1";
$database_name = "app-database";

$bdd = new PDO("mysql:host=$host;dbname=$database_name", "root", "root");

// VOTRE PREMIERE REQUETE SQL EN PHP
$request = $bdd->query("SELECT * FROM Product");

$livre_tableau= $request->fetchAll();

var_dump($livre_tableau);


$isSuccessful = false;
// insert
if (
    isset($_POST["titre"]) && 
    isset($_POST["auteur"])&&
    isset($_POST["titre1"]) && 
    isset($_POST["auteur1"])&&
    isset($_POST["titre2"]) && 
    isset($_POST["auteur2"])

    ){ 
$request = $bdd->prepare("INSERT INTO Book (titre,auteur) VALUES (?,?)");

// Je l'execute
$isSuccessful = $request->execute([
    $_POST['titre'],
    $_POST['auteur']
   
]);

$isSuccessful = $request->execute([
    $_POST['titre1'],
    $_POST['auteur1']
   
]);
$isSuccessful = $request->execute([
    $_POST['titre2'],
    $_POST['auteur2']
   
]);
 } 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  
   
    
    <?php if($isSuccessful == true) :?>
        <p> Nouveau livre ajouté !:</p>   
    <?php endif; ?>
    <h2> <span color>Liste des produits <h2>
    <?php foreach ($livre_tableau as $tableau): ?>
        <p> <?= $tableau["name"] ?> </p>
    <?php endforeach;?>    

</body>
</html>
    </pre>
<a href="test.php">clique>