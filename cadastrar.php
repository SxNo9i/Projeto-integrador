<?php
include 'conexao.php';

if ($_POST) {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO usuarios (nome, email, senha, tipo)
            VALUES ('$nome', '$email', '$senha', '$tipo')";

    $conn->query($sql);

    header("Location: index.php");
}

$conn->close();
?>