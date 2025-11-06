<pre>
<?php
$host = "127.0.0.1";
$database_name = "app-database";

$bdd = new PDO("mysql:host=$host;dbname=$database_name", "root", "root");




// VOTRE PREMIERE REQUETE SQL EN PHP
// Je prépare la requête
$request = $bdd->prepare("SELECT * FROM Book;");

// Je l'execute
$request->execute();
// je récupère le resultat


$livre_tableau= $request ->fetchAll();
var_dump($livre_tableau);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php foreach ($livre_tableau as $tableau): ?>
        <p> <?= $livre["titre"] ?> </p>
    <?php endforeach;?>
</body>
</html>
    </pre>
