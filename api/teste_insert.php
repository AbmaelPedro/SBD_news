<?php
require_once __DIR__ . '/../config/db.php';
session_start();
$_SESSION['uid'] = 1; // força autor_id

$slug = 'noticia-teste-' . uniqid();
$stmt = $pdo->prepare("INSERT INTO noticias
    (titulo, slug, resumo, conteudo, imagem_url, categoria_id, autor_id, publicado, publicado_em)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");

$ok = $stmt->execute([
    'Título de teste',
    $slug,
    'Resumo de teste',
    'Conteúdo de teste',
    null,
    1, // categoria_id
    1, // autor_id
    1  // publicado
]);

echo $ok ? '✅ Inserido com sucesso' : '❌ Falha ao inserir';
