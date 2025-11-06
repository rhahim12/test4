<?php
$host = "127.0.0.1";
$database_name = "app-database";

$bdd = new PDO("mysql:host=$host;dbname=$database_name", "root", "root");
$request = $bdd->query("SELECT * FROM Book ");

$livre_tableau= $request->fetchAll();
$age= htmlspecialchars("harry");
var_dump($age);
$issucess = false;

if (
    isset($_POST["titre"]) && 
    isset($_POST["auteur"])


    ){ 
        
         if($_POST['titre'] == $age){
                header('location:login2.php');



            }elseif($_POST['auteur']== $livre_tableau){
                header('location:login2.php');
            
 }

 }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>logiiiiiiiii</title>
</head>
<body>
    <div align= "center">
    <form action="" method="POST">
        <input type="text" name="titre" placeholder="titre" required><br>
        <input type="text" name="auteur" placeholder="auteur" required><br>
     
        <button>Se connecter</button>

    </form>
    
</body>
</html>