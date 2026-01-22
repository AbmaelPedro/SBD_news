<!-- public/admin/dashboard.php -->
<?php session_start(); if(!isset($_SESSION['uid'])){ header('Location: login.php'); exit; } ?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
  <title>Dashboard — SBD NEWS</title>
</head>
<body>
<header class="header">
  <div class="brand">SBD <span class="accent">NEWS</span> — Admin</div>
  <div class="search-bar"><a class="btn-primary" href="logout.php">Sair</a></div>
</header>
<main class="container">
  <div class="grid">
    <section class="card">
      <div class="card-body">
        <h2 class="card-title">Notícias</h2>
        <a class="btn-primary" href="noticias.php">Gerenciar</a>
      </div>
    </section>
    <section class="card">
      <div class="card-body">
        <h2 class="card-title">Categorias</h2>
        <a class="btn-primary" href="categorias.php">Gerenciar</a>
      </div>
    </section>
    <section class="card">
      <div class="card-body">
        <h2 class="card-title">Usuários</h2>
        <a class="btn-primary" href="usuarios.php">Gerenciar</a>
      </div>
    </section>
  </div>
</main>
<script src="../assets/js/admin.js"></script>
</body>
</html>
