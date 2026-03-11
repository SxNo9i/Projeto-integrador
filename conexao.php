<?php
$servername = "localhost";
$username = "root";
$password = "Senac@trijuntos25";
$dbname = "meubanco";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>