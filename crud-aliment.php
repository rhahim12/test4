<?php
// Connexion à la base de données
function connect() {
    // Remplacez les valeurs ci-dessous par celles de votre base de données
    $host = "127.0.0.1";
    $database_name = "app-database";
    $user = 'root';
    $password = 'root';
    return new PDO("mysql:host=$host;dbname=$database_name", "root", "root");
}

//create
function add($titre, $description, $temps) {
    $db = connect();
    $sql = "INSERT INTO recettes (titre, description, temps) VALUES (:titre, :description, :temps)";
    $stmt = $db->prepare($sql);
    $stmt->execute(['titre' => $titre, 'description' => $description, 'temps' => $temps]);
}

//read
function getById($id) {
    $db = connect();
    $sql = "SELECT * FROM recettes WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//read
function getAll() {
    $db = connect();
    $sql = "SELECT * FROM recettes";
    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

//delete
function deleteById($id) {
    $db = connect();
    $sql = "DELETE FROM recettes WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $id]);
}
var_dump($_GET);

//update
function update($id, $titre, $description, $temps) {
    $db = connect();
    $sql = "UPDATE recettes SET titre = :titre, description = :description, temps = :temps WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $id, 'nom' => $nom, 'type' => $type, 'calories' => $calories]);
}
?>

