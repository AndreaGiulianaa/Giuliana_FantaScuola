<?php
//inizializzazioneee
$host = "localhost";
$user = "root";
$password = "root";
$database = "onefootball";

//Creazione della connessione
$conn = new mysqli($host, $user, $password, $database);

if($conn -> connect_error){
    die("Errore di connessione al database: " . $conn -> connect_error);
}

$conn -> set_charset("utf8mb4");
?>