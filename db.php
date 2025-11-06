<?php

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '1234';
$db_name = 'bibliotheque';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name",
    $db_user,
    $db_pass);
} catch (PDOException $e){
    die("Erreur DB : " . $e->getMessage());
}
