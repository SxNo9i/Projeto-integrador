<?php
session_start();

// Configuração da conexão 
$host = 'localhost';
$dbname = 'cfc_instrutores';   
$username = 'root';
$password = 'Senac@trijuntos25';                // geralmente vazio no XAMPP/WAMP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco: " . $e->getMessage());
}

// ================================================
// PROCESSAMENTO DOS FORMULÁRIOS (todos em uma só página)
// ================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ------------------- CADASTRO USUÁRIO -------------------
    if (isset($_POST['cadastrar_usuario'])) {
        $nome     = trim($_POST['nome']);
        $email    = trim($_POST['email']);
        $cidade   = trim($_POST['cidade']);
        $senha    = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $telefone = trim($_POST['telefone']);

        try {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, cidade, senha, telefone, tipo) 
                                   VALUES (?, ?, ?, ?, ?, 'usuario')");
            $stmt->execute([$nome, $email, $cidade, $senha, $telefone]);
            echo '<script>alert("✅ Usuário cadastrado com sucesso!");</script>';
        } catch (Exception $e) {
            echo '<script>alert("Erro ao cadastrar usuário: ' . $e->getMessage() . '");</script>';
        }
    }

    // ------------------- CADASTRO INSTRUTOR -------------------
    if (isset($_POST['cadastrar_instrutor'])) {
        $nome          = trim($_POST['nome']);
        $anos          = (int)$_POST['anos_formacao'];
        $categorias    = $_POST['categorias'];
        $preco         = $_POST['preco'];
        $email         = trim($_POST['email']);
        $senha         = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $cidade        = trim($_POST['cidade']);
        $registro_cfc  = trim($_POST['registro_cfc']);

        try {
            $stmt = $pdo->prepare("INSERT INTO instrutores 
                (nome, anos_experiencia, categorias, preco_aula, email, senha, cidade, registro_cfc) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $anos, $categorias, $preco, $email, $senha, $cidade, $registro_cfc]);
            echo '<script>alert("✅ Instrutor cadastrado com sucesso!");</script>';
        } catch (Exception $e) {
            echo '<script>alert("Erro ao cadastrar instrutor: ' . $e->getMessage() . '");</script>';
        }
    }

    // ------------------- CONTRATAR AULA -------------------
    if (isset($_POST['contratar_aula'])) {
        $instrutor    = $_POST['instrutor'];
        $aluno_nome   = trim($_POST['aluno_nome']);
        $aluno_email  = trim($_POST['aluno_email']);
        $telefone     = trim($_POST['telefone']);
        $data_aula    = $_POST['data_aula'];
        $mensagem     = trim($_POST['mensagem'] ?? '');

        try {
            $stmt = $pdo->prepare("INSERT INTO contratações 
                (instrutor_nome, aluno_nome, aluno_email, telefone, data_aula, mensagem) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$instrutor, $aluno_nome, $aluno_email, $telefone, $data_aula, $mensagem]);
            echo '<script>alert("✅ Pedido de contratação enviado com sucesso! Aguarde o contato do instrutor.");</script>';
        } catch (Exception $e) {
            echo '<script>alert("Erro ao enviar pedido: ' . $e->getMessage() . '");</script>';
        }
    }

    // ------------------- LOGIN USUÁRIO -------------------
    if (isset($_POST['login_usuario'])) {
        $email = trim($_POST['email_usuario']);
        $senha = $_POST['senha_usuario'];

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND tipo = 'usuario'");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['tipo']    = 'usuario';
            echo '<script>alert("✅ Login de USUÁRIO realizado!");</script>';
        } else {
            echo '<script>alert("Email ou senha incorretos!");</script>';
        }
    }

    // ------------------- LOGIN INSTRUTOR -------------------
    if (isset($_POST['login_instrutor'])) {
        $registro = trim($_POST['registro']);
        $senha    = $_POST['senha_instrutor'];

        $stmt = $pdo->prepare("SELECT * FROM instrutores WHERE registro_cfc = ?");
        $stmt->execute([$registro]);
        $instr = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($instr && password_verify($senha, $instr['senha'])) {
            $_SESSION['user_id'] = $instr['id'];
            $_SESSION['tipo']    = 'instrutor';
            echo '<script>alert("✅ Login de INSTRUTOR realizado!");</script>';
        } else {
            echo '<script>alert("Registro CFC ou senha incorretos!");</script>';
        }
    }
}

            // Lista simples de cidades do RS (fácil de expandir)
            $cidades_rs = [
              'Porto Alegre', 'Caxias do Sul', 'Pelotas', 'Canoas', 'Santa Maria',
              'Gravataí', 'Novo Hamburgo', 'São Leopoldo', 'Bento Gonçalves', 'Uruguaiana'
            ];
            foreach ($cidades_rs as $cidade) {
              echo "<option>$cidade</option>";
            }
            
?>

