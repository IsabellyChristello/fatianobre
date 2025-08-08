<?php
include 'conexao.php';

// ALTERE AQUI: Defina o usuário e a nova senha
$usuario = 'admin';  // Usuário que você quer alterar
$nova_senha = '123456';  // Nova senha que você quer usar

// Gera o hash da nova senha
$senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

// Atualiza no banco de dados
$sql = "UPDATE admin SET senha = ? WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $senha_hash, $usuario);

if ($stmt->execute()) {
    echo "<h2>✅ Senha alterada com sucesso!</h2>";
    echo "<p><strong>Usuário:</strong> $usuario</p>";
    echo "<p><strong>Nova senha:</strong> $nova_senha</p>";
    echo "<p><strong>Hash gerado:</strong> $senha_hash</p>";
    echo "<hr>";
    echo "<p><a href='admin_login.php'>👉 Ir para o login</a></p>";
    echo "<p><strong>⚠️ IMPORTANTE:</strong> Delete este arquivo após usar!</p>";
} else {
    echo "<h2>❌ Erro ao alterar senha!</h2>";
    echo "<p>Erro: " . $conn->error . "</p>";
}
?>
