<?php

//Informations de connexion à la BDD
$host = "localhost";
$dbname = "bibliotheque";
$user = "root";
$pass = "root";

try{
    // création d'une instance PDO ( Php Data Object )
    $pdo = new PDO("mysql:host=$host; dbname=$dbname; charset=utf8", $user,$pass);
    // configuration de PDO en cas d'exception
    $pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
} catch(PDOException $e){
// en cas d'erreur
    die("erreur de connexion : " .$e->getMessage());
}
