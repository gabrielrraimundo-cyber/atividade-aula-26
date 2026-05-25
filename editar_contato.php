<?php
require_once "config.php";
include "cabecalho.php";

$id = (int)($_GET['id'] ?? 0);
$erro = "";

// Busca os dados atuais do contato
$stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ?");
$stmt->execute([$id]);
$contato = $stmt->fetch();

if (!$contato) {
    die("Contato não encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (empty($nome) || empty($email)) {
        $erro = "Os campos Nome e E-mail são obrigatórios.";
    } else {
        $stmt = $pdo->prepare("UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?");
        $stmt->execute([$nome, $email, $telefone, $id]);
        header('Location: index.php');
        exit;
    }
}
?>

<h2>Editar Contato</h2>

<?php if (!empty($erro)): ?>
    <p style="color: red;"><?php echo $erro; ?></p>
<?php endif; ?>

<form action="" method="POST">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?php echo htmlspecialchars($contato['nome']); ?>"><br><br>
    
    <label>E-mail:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($contato['email']); ?>"><br><br>
    
    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?php echo htmlspecialchars($contato['telefone']); ?>"><br><br>
    
    <button type="submit">Atualizar</button>
</form>

<br>
<a href="index.php">Cancelar e Voltar</a>
</body>
</html>