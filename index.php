<?php
$host = "127.0.0.1";
$database_name = "app-database";

$bdd = new PDO("mysql:host=$host;dbname=$database_name", "root", "root");

// VOTRE PREMIERE REQUETE SQL EN PHP

// Je prépare la requête
$request = $bdd->query("SELECT * FROM Book");

$livre_tableau= $request->fetchAll();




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

  
      
// Je prépare la requête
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
    <form action="" method="POST">
        <input type="text" name="titre" placeholder="titre" required>
        <input type="text" name="auteur" placeholder="auteur" required><br>
        <input type="text" name="titre1" placeholder="titre" required>
        <input type="text" name="auteur1" placeholder="auteur" required><br>
        <input type="text" name="titre2" placeholder="titre" required>
        <input type="text" name="auteur2" placeholder="auteur" required><br>
     
        <button>ajout</button>

    </form>
   
    
    <?php if($isSuccessful == true) :?>
        <p> Nouveau livre ajouté !:</p>   
    <?php endif; ?>
    <?php if($isSuccessful == false) :?>
        <p> Erreur d'ajout <p>
    <?php endif; ?>        
    <h2> <span color>Liste des livres <h2>
    <?php foreach ($livre_tableau as $tableau): ?>
        <p> <?= $tableau["titre"] ?> </p>
        <a href="delete.php?id=<?=$tableau["id"]?>">Supprimer</a> 
    <?php endforeach;?> 
      

</body>
</html>
    </pre>


<?php
require_once 'crud-aliment.php';

// Ajout d'un aliment via le formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $temps = $_POST['temps'];
    add($titre, $description, $temps);
}

$recettes = getAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Aliments</title>
</head>
<body>
    <h1>CRUD Aliments</h1>

    <!-- Formulaire pour ajouter un aliment -->
    <form action=""  method="POST">
        <input type="text" name="titre" placeholder="Nom de l'aliment" required>
        <input type="text" name="description" placeholder="Type de l'aliment" required>
        <input type="number" name="temps" placeholder="Calories" required>
        <button type="submit">Ajouter</button>
    </form>

    <!-- Liste des aliments -->
    <h2>Liste des recettes</h2>
    <ul>
        <?php foreach ($recettes as $recettes): ?>
            <li>
                <?= $recettes['titre'] ?> (<?= $recettes['description'] ?>) - <?= $recettes['temps'] ?> grammes
                <a href="delete.php?id=<?=$recettes["id"]?>">Enlever</a> 
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>    