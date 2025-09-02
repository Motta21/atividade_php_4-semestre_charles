<?php
include "db.php";

$database = new Database();
$db = $database->getConnection();

$sql = "SELECT * FROM produtos";
$stmt = $db->prepare($sql);
$stmt->execute();
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>