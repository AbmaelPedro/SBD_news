<?php
session_start();
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

// Função para gerar slug a partir do título
function slugify($s){
  $s = iconv('UTF-8','ASCII//TRANSLIT',$s);
  $s = preg_replace('/[^a-zA-Z0-9]+/','-', strtolower($s));
  return trim($s,'-');
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // 🔎 Busca de notícias (usado pelo main.js)
    $search = $_GET['search'] ?? '';
    $sql = "SELECT n.id, n.titulo, n.slug, n.resumo, n.imagem_url,
                   c.nome AS categoria,
                   DATE_FORMAT(n.publicado_em, '%d/%m/%Y %H:%i') AS publicado_em_fmt
            FROM noticias n
            JOIN categorias c ON c.id = n.categoria_id
            WHERE n.publicado = 1
              AND (n.titulo LIKE ? OR n.resumo LIKE ? OR n.conteudo LIKE ?)
            ORDER BY n.publicado_em DESC
            LIMIT 50";
    $stmt = $pdo->prepare($sql);
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';

    try {
        if ($action === 'create') {
            $d = $input['data'] ?? [];
            if (empty($d['titulo']) || empty($d['conteudo']) || empty($d['categoria_id'])) {
                echo json_encode(['ok'=>false,'error'=>'Título, conteúdo e categoria são obrigatórios.']); exit;
            }

            $slug = slugify($d['titulo']);
            $stmt = $pdo->prepare("INSERT INTO noticias
                (titulo, slug, resumo, conteudo, imagem_url, categoria_id, autor_id, publicado, publicado_em)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, CASE WHEN ?=1 THEN NOW() ELSE NULL END)");
            $ok = $stmt->execute([
                $d['titulo'],
                $slug,
                $d['resumo'] ?? null,
                $d['conteudo'],
                $d['imagem_url'] ?? null,
                (int)$d['categoria_id'],
                $_SESSION['uid'] ?? 1, // autor logado
                (int)($d['publicado'] ?? 0),
                (int)($d['publicado'] ?? 0)
            ]);
            if ($ok) {
                echo json_encode(['ok'=>true,'message'=>'Notícia publicada com sucesso!','slug'=>$slug]); 
            } else {
                echo json_encode(['ok'=>false,'error'=>'Erro ao publicar notícia.']);
            }
            exit;
        }

        if ($action === 'update') {
            $id = (int)($input['id'] ?? 0);
            $fields = $input['data'] ?? [];
            if(!$id || empty($fields)){
                echo json_encode(['ok'=>false,'error'=>'Dados inválidos para atualização.']); exit;
            }

            $set = []; $vals = [];
            foreach(['titulo','resumo','conteudo','imagem_url','categoria_id','publicado','destaque'] as $f){
                if(isset($fields[$f])){
                    $set[] = "$f = ?";
                    $vals[] = $fields[$f];
                }
            }
            if(isset($fields['publicado'])){
                $set[] = "publicado_em = CASE WHEN ?=1 THEN NOW() ELSE publicado_em END";
                $vals[] = (int)$fields['publicado'];
            }
            $vals[] = $id;
            $sql = "UPDATE noticias SET ".implode(', ', $set)." WHERE id = ?";
            $ok = $pdo->prepare($sql)->execute($vals);
            echo json_encode($ok ? ['ok'=>true,'message'=>'Notícia atualizada com sucesso!'] 
                                 : ['ok'=>false,'error'=>'Erro ao atualizar notícia.']);
            exit;
        }

        if ($action === 'delete') {
            $id = (int)($input['id'] ?? 0);
            if(!$id){ echo json_encode(['ok'=>false,'error'=>'ID inválido.']); exit; }
            $ok = $pdo->prepare("DELETE FROM noticias WHERE id=?")->execute([$id]);
            echo json_encode($ok ? ['ok'=>true,'message'=>'Notícia excluída com sucesso!'] 
                                 : ['ok'=>false,'error'=>'Erro ao excluir notícia.']);
            exit;
        }

        echo json_encode(['ok'=>false,'error'=>'Ação desconhecida.']);
    } catch (Exception $e) {
        echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
    }
}
