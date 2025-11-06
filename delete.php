<?php
$host = "127.0.0.1";
$database_name = "app-database";

$bdd = new PDO("mysql:host=$host;dbname=$database_name", "root", "root");

if (isset($_GET['id'])){
   

// Je prépare la requête
$request = $bdd->prepare("DELETE FROM Book WHERE id = ?");

//execute
$isSuccessful = $request->execute([
    $_GET['id'],
   
]);
var_dump($_GET);


}

?>



<a href= "/">home</a>


