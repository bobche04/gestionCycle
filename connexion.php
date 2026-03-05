<?php
$host = 'localhost';
$dbname = 'cycles';
$username = 'root';
$password = '7638';

try {
    $db=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connection : " .$e->getMessage());
}
?>