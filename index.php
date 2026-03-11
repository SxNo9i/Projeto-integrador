<?php include 'conexao.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Instrutores RS</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/tema.css">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm">
  <div class="container">
    <span class="navbar-brand fw-bold">Instrutores RS</span>
    <div>
      <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#loginModal">Entrar</button>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#cadastroModal">Cadastrar</button>
    </div>
  </div>
</nav>

<div class="container mt-4">

<h5 class="mb-3">Filtrar por Estado e Cidade</h5>

<form method="GET">
<div class="row g-2">

  <div class="col-12 col-md-6">
    <select class="form-select" disabled>
      <option>Rio Grande do Sul</option>
    </select>
  </div>

  <div class="col-12 col-md-6">
    <select name="cidade" class="form-select">
      <option value="">Selecione a cidade</option>
      <option>Porto Alegre</option>
      <option>Caxias do Sul</option>
      <option>Pelotas</option>
      <option>Santa Maria</option>
      <option>Gravataí</option>
      <option>Viamão</option>
      <option>Novo Hamburgo</option>
      <option>São Leopoldo</option>
      <option>Rio Grande</option>
      <option>Alvorada</option>
      <option>Passo Fundo</option>
      <option>Sapucaia do Sul</option>
      <option>Uruguaiana</option>
      <option>Santa Cruz do Sul</option>
      <option>Cachoeirinha</option>
      <option>Bento Gonçalves</option>
      <option>Bagé</option>
      <option>Erechim</option>
      <option>Guaíba</option>
      <option>Lajeado</option>
    </select>
  </div>

  <div class="col-12">
    <button class="btn btn-success w-100">Filtrar</button>
  </div>

</div>
</form>

</div>

<div class="container mt-4">

<button class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#postModal">
Adicionar Post
</button>

<div class="row">

<?php
$sql = "SELECT * FROM posts";
$result = $conn->query($sql);

if($result->num_rows > 0){
  while($row = $result->fetch_assoc()){
?>

<div class="col-12 col-md-6 col-lg-4 mb-4">
  <div class="card shadow-sm">
    <img src="<?php echo $row['imagem_path']; ?>" class="card-img-top" style="height:200px;object-fit:cover;">
    
    <div class="card-body">
      <h5 class="card-title"><?php echo $row['nome_instrutor']; ?></h5>
      
      <p class="card-text">
        <strong>Especialização:</strong> <?php echo $row['especializacao']; ?><br>
        <strong>Aulas ministradas:</strong> <?php echo $row['aulas_ministradas']; ?><br>
        <strong>Preço:</strong> R$ <?php echo number_format($row['preco'],2,',','.'); ?><br>
        <strong>Cidade:</strong> <?php echo $row['cidade']; ?>
      </p>

      <button class="btn btn-success w-100"
              data-bs-toggle="modal"
              data-bs-target="#contratarModal<?php echo $row['id']; ?>">
        Contratar Aula
      </button>
    </div>
  </div>
</div>

<!-- MODAL CONTRATAR -->
<div class="modal fade" id="contratarModal<?php echo $row['id']; ?>">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <form action="contratar.php" method="POST">
        <h5>Contratar Aula - <?php echo $row['nome_instrutor']; ?></h5>

        <input type="hidden" name="instrutor_id" value="<?php echo $row['id']; ?>">

        <input class="form-control mb-2" name="nome_aluno" placeholder="Seu Nome" required>
        <input class="form-control mb-2" type="email" name="email" placeholder="Seu Email" required>
        <input class="form-control mb-2" type="date" name="data_aula" required>

        <button class="btn btn-success w-100">Confirmar Contratação</button>
      </form>
    </div>
  </div>
</div>

<?php
  }
} else {
  echo "<p>Nenhum instrutor cadastrado ainda.</p>";
}

$conn->close();
?>

</div>
</div>

<!-- MODAL CADASTRO -->
<div class="modal fade" id="cadastroModal">
<div class="modal-dialog">
<div class="modal-content p-3">
<form action="cadastrar.php" method="POST">
<h5>Cadastrar</h5>
<input class="form-control mb-2" name="nome" placeholder="Nome">
<input class="form-control mb-2" name="email" placeholder="Email">
<input class="form-control mb-2" type="password" name="senha" placeholder="Senha">

<select class="form-control mb-2" name="tipo">
<option value="usuario">Usuário</option>
<option value="instrutor">Instrutor</option>
</select>

<button class="btn btn-primary w-100">Cadastrar</button>
</form>
</div>
</div>
</div>

<!-- MODAL LOGIN -->
<div class="modal fade" id="loginModal">
<div class="modal-dialog">
<div class="modal-content p-3">
<form action="login.php" method="POST">
<h5>Entrar</h5>
<input class="form-control mb-2" name="email" placeholder="Email">
<input class="form-control mb-2" type="password" name="senha" placeholder="Senha">
<button class="btn btn-success w-100">Entrar</button>
</form>
</div>
</div>
</div>

<!-- MODAL POST -->
<div class="modal fade" id="postModal">
<div class="modal-dialog">
<div class="modal-content p-3">
<form action="adicionar_post.php" method="POST" enctype="multipart/form-data">
<h5>Novo Instrutor</h5>
<input class="form-control mb-2" name="nome_instrutor" placeholder="Nome do Instrutor">
<input class="form-control mb-2" name="especializacao" placeholder="Especializações">
<input class="form-control mb-2" type="number" name="aulas_ministradas" placeholder="Número de aulas">
<input class="form-control mb-2" type="number" step="0.01" name="preco" placeholder="Preço da Aula (R$)">
<input class="form-control mb-2" name="cidade" placeholder="Cidade">
<input class="form-control mb-2" type="file" name="imagem">
<button class="btn btn-success w-100">Cadastrar Post</button>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>