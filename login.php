<?php
$host = "127.0.0.1";
$database_name = "app-database";
$isSuccess = false;
$bdd = new PDO("mysql:host=$host;dbname=$database_name", "root", "root");

// VOTRE PREMIERE REQUETE SQL EN PHP

// Je prépare la requête
$request = $bdd->prepare("SELECT * FROM User where email=?");
$isSuccess = $request->execute([
    $_POST['titre'],

   
]);

$livre_tableau= $request->fetchAll();
var_dump($livre_tableau);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="login.php" method="POST">
        <input type="text" name="user" placeholder="username" required>
        <input type="text" name="titre" placeholder="email" required>
        <input type="password" name="auteur" placeholder="password" required><br>
     
        <button>ajout</button>

    </form>
</body>
</html>
<a href="inscription.php">home>