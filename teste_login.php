<?php session_start(); require_once __DIR__ . '/config/db.php'; ?>
<?php
// Ajuste aqui para testar
$usuarioTeste = 'administrador';   // o login que você cadastrou
$senhaTeste   = 'admin'; // a senha original usada para gerar o hash

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND ativo = 1");
$stmt->execute([$usuarioTeste]);
$u = $stmt->fetch();

if (!$u) {
    echo "Usuário não encontrado ou inativo.<br>";
    exit;
}

echo "<h3>Usuário encontrado:</h3>";
echo "ID: {$u['id']}<br>";
echo "Login: {$u['usuario']}<br>";
echo "Role: {$u['role']}<br>";
echo "Hash armazenado: {$u['senha_hash']}<br>";

if (password_verify($senhaTeste, $u['senha_hash'])) {
    echo "<p style='color:green'>✅ Senha confere com o hash!</p>";
} else {
    echo "<p style='color:red'>❌ Senha NÃO confere com o hash.</p>";
}
