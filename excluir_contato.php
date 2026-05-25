<?php
require_once "config.php";
include "cabecalho.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ?");
$stmt->execute([$id]);
$contato = $stmt->fetch();

if (!$contato) {
    die("Contato não encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM contatos WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>

<h2>Confirmar Exclusão</h2>
<p style="color: darkred;">Tem certeza de que deseja excluir permanentemente este contato?</p>

<p><strong>Nome:</strong> <?php echo htmlspecialchars($contato['nome']); ?></p>
<p><strong>E-mail:</strong> <?php echo htmlspecialchars($contato['email']); ?></p>

<form action="" method="POST">
    <button type="submit" style="background-color: red; color: white; border: none; padding: 10px 20px; cursor: pointer;">Sim, Excluir</button>
    <a href="index.php" style="margin-left: 15px;">Cancelar</a>
</form>
</body>
</html>