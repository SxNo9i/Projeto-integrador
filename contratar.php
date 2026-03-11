<?php
include 'conexao.php';

if ($_POST) {

    $instrutor = $_POST['instrutor_id'];
    $nome = $_POST['nome_aluno'];
    $email = $_POST['email'];
    $data = $_POST['data_aula'];

    $sql = "INSERT INTO contratacoes 
            (instrutor_id, nome_aluno, email, data_aula)
            VALUES 
            ('$instrutor','$nome','$email','$data')";

    $conn->query($sql);

    header("Location: index.php");
}

$conn->close();
?>