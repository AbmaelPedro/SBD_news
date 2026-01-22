<!-- public/admin/noticias.php -->
<?php session_start(); require_once __DIR__ . '/../config/db.php';
if(!isset($_SESSION['uid'])){ header('Location: login.php'); exit; }
$cats = $pdo->query("SELECT id, nome FROM categorias WHERE ativo=1 ORDER BY nome")->fetchAll();
$news = $pdo->query("SELECT n.id, n.titulo, n.slug, n.publicado, c.nome AS categoria, n.atualizado_em
                     FROM noticias n JOIN categorias c ON c.id=n.categoria_id
                     ORDER BY n.atualizado_em DESC LIMIT 100")->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
  <title>Gerenciar notícias — SBD NEWS</title>
</head>
<body>
<header class="header"><div class="brand">SBD <span class="accent">NEWS</span> — Notícias</div></header>
<main class="container">
  <div class="card">
    <div class="card-body">
      <h2 class="card-title">Nova notícia</h2>
      <form id="formNova">
        <input name="titulo" placeholder="Título" required style="width:100%;padding:8px;margin:6px 0">
        <textarea name="resumo" placeholder="Resumo" style="width:100%;padding:8px;margin:6px 0"></textarea>
        <textarea name="conteudo" placeholder="Conteúdo" required style="width:100%;padding:8px;margin:6px 0" rows="8"></textarea>
        <input name="imagem_url" placeholder="URL da imagem" style="width:100%;padding:8px;margin:6px 0">
        <select name="categoria_id" required style="width:100%;padding:8px;margin:6px 0">
          <?php foreach($cats as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
          <?php endforeach; ?>
        </select>
        <label><input type="checkbox" name="publicado" value="1"> Publicar imediatamente</label>
        <button class="btn-primary" type="submit">Salvar</button>
      </form>
    </div>
  </div>

  <div class="card" style="margin-top:16px">
    <div class="card-body">
      <h2 class="card-title">Lista</h2>
      <table style="width:100%;border-collapse:collapse">
        <thead>
          <tr><th>ID</th><th>Título</th><th>Categoria</th><th>Status</th><th>Atualizado</th><th>Ações</th></tr>
        </thead>
        <tbody id="listaAdmin">
          <?php foreach($news as $n): ?>
            <tr>
              <td><?= $n['id'] ?></td>
              <td><?= htmlspecialchars($n['titulo']) ?></td>
              <td><?= htmlspecialchars($n['categoria']) ?></td>
              <td><?= $n['publicado'] ? 'Publicado' : 'Rascunho' ?></td>
              <td><?= date('d/m/Y H:i', strtotime($n['atualizado_em'])) ?></td>
              <td>
                <button class="btn-primary" data-edit="<?= $n['id'] ?>">Editar</button>
                <button class="btn-primary" data-del="<?= $n['id'] ?>" style="background:#c62828;color:#fff">Excluir</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<script src="../assets/js/admin.js"></script>
</body>
</html>
