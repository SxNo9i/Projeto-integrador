<?php

$pdo = new PDO(
  "mysql:host=localhost;dbname=meubanco;charset=utf8mb4",
  "root",
  "Senac@trijuntos25"
);

// Busca todas as imagens (mais recentes primeiro)
$imagens = $pdo->query(
  "SELECT imagem_path FROM produto_imagens ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Galeria</title>
  <style>
    body { font-family: Arial; margin: 20px; }
    .grid { display: flex; flex-wrap: wrap; gap: 12px; }
    .card { width: 180px; border: 1px solid #ddd; padding: 8px; border-radius: 8px; }
    .card img { width: 100%; height: 140px; object-fit: cover; border-radius: 6px; display: block; }
    .empty { color: #666; }
  </style>
</head>
<body>

  <h2>Galeria de Imagens</h2>

  <?php if (count($imagens) === 0): ?>
    <p class="empty">Nenhuma imagem cadastrada ainda.</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($imagens as $img): ?>
        <div class="card">
          <img src="<?= htmlspecialchars($img['imagem_path']) ?>" alt="Imagem">
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</body>
</html>