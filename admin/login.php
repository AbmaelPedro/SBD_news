<!-- public/admin/login.php -->
<?php session_start(); require_once __DIR__ . '/../config/db.php'; ?>
<?php
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $usuario = $_POST['usuario'] ?? '';
  $senha = $_POST['senha'] ?? '';
  $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND ativo = 1");
  $stmt->execute([$usuario]);
  $u = $stmt->fetch();
  if($u && password_verify($senha, $u['senha_hash'])){
    $_SESSION['uid'] = $u['id'];
    $_SESSION['role'] = $u['role'];
    header('Location: dashboard.php'); exit;
  } else {
    $error = 'Credenciais inválidas';
  }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
  <title>Login — SBD NEWS</title>
</head>
<body>
<main class="container">
  <div class="card" style="max-width:420px;margin:40px auto">
    <div class="card-body">
      <h1 class="card-title">Acesso administrativo</h1>
      <?php if($error): ?><p style="color:#c62828"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <form method="post">
        <label>Usuário</label>
        <input type="text" name="usuario" required style="width:100%;padding:8px;margin:6px 0">
        <label>Senha</label>
        <input type="password" name="senha" required style="width:100%;padding:8px;margin:6px 0">
        <button class="btn-primary" type="submit">Entrar</button>
      </form>
    </div>
  </div>
</main>
</body>
</html>
