<?php
require_once "config.php";
include "cabecalho.php";
include_once "funcoes_produtos.php";

$erro = "";
$sucesso = "";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Busca produto atual
$produtoAtual = null;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
    $stmt->execute([$id]);
    $produtoAtual = $stmt->fetch();
}

if (!$produtoAtual) {
    $erro = 'Produto não encontrado.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0 && $produtoAtual) {
    $nome      = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco     = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $estoque   = trim($_POST['estoque'] ?? '');

    $novoNomeArquivo = $produtoAtual['imagem']; // mantém atual por padrão

    if (empty($nome) || $preco === '' || $estoque === '') {
        $erro = "Os campos Nome, Preço e Estoque são obrigatórios.";
    } elseif (!is_numeric($preco) || $preco < 0) {
        $erro = "O preço deve ser um número positivo.";
    } elseif ((!filter_var($estoque, FILTER_VALIDATE_INT) && $estoque !== '0') || $estoque < 0) {
        $erro = "O estoque deve ser um número inteiro não negativo.";
    } else {
        // Upload opcional
        if (!empty($_FILES['imagem']['name'])) {
            $extensao  = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $permitidos = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array(strtolower($extensao), $permitidos)) {
                $erro = 'Tipo de imagem não permitido. Use JPG, JPEG, PNG ou WEBP.';
            } else {
                $nomeArquivo = uniqid('prod_') . '.' . $extensao;
                $destino = 'uploads/' . $nomeArquivo;

                if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                    $erro = 'Falha ao salvar o arquivo enviado.';
                } else {
                    // remove imagem antiga (se existir)
                    if (!empty($produtoAtual['imagem']) && file_exists('uploads/' . $produtoAtual['imagem'])) {
                        @unlink('uploads/' . $produtoAtual['imagem']);
                    }
                    $novoNomeArquivo = $nomeArquivo;
                }
            }
        }

        if (empty($erro)) {
            $stmt = $pdo->prepare('UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ? WHERE id = ?');
            $stmt->execute([$nome, $descricao, $preco, $estoque, $novoNomeArquivo, $id]);

            $sucesso = 'Produto atualizado com sucesso!';
            // Atualiza dados em memória para renderizar
            $produtoAtual['nome'] = $nome;
            $produtoAtual['descricao'] = $descricao;
            $produtoAtual['preco'] = $preco;
            $produtoAtual['estoque'] = $estoque;
            $produtoAtual['imagem'] = $novoNomeArquivo;

            header('Location: produtos.php');
            exit;
        }
    }
}

?>

<h2>Editar Produto</h2>

<?php if (!empty($erro)): ?>
    <p style="color: red;"> <?php echo $erro; ?> </p>
<?php endif; ?>

<?php if (!empty($sucesso)): ?>
    <p style="color: green;"> <?php echo $sucesso; ?> </p>
<?php endif; ?>

<?php if ($produtoAtual): ?>
    <form action="editar_produto.php?id=<?php echo (int)$id; ?>" method="POST" enctype="multipart/form-data">
        <label>Nome do Produto:</label><br>
        <input type="text" name="nome" value="<?php echo htmlspecialchars($produtoAtual['nome']); ?>"><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" rows="4" cols="30"><?php echo htmlspecialchars($produtoAtual['descricao']); ?></textarea><br><br>

        <label>Preço (ex: 1250.50):</label><br>
        <input type="text" name="preco" value="<?php echo htmlspecialchars((string)$produtoAtual['preco']); ?>" placeholder="0.00"><br><br>

        <label>Quantidade em Estoque:</label><br>
        <input type="number" name="estoque" min="0" value="<?php echo htmlspecialchars((string)$produtoAtual['estoque']); ?>"><br><br>

        <label>Imagem do Produto (opcional):</label><br>
        <?php
            $imgAtualTag = '<i>Sem imagem</i>';
            if (!empty($produtoAtual['imagem']) && file_exists('uploads/' . $produtoAtual['imagem'])) {
                $imgAtualTag = "<img src='uploads/" . htmlspecialchars($produtoAtual['imagem']) . "' width='80' height='80' style='object-fit: cover;'>";
            }
        ?>
        <div style="margin-bottom: 8px;">Imagem atual: <?php echo $imgAtualTag; ?></div>
        <input type="file" name="imagem"><br><br>

        <button type="submit">Salvar Alterações</button>
    </form>

    <br>
    <a href="produtos.php">Voltar para a Listagem</a>
<?php endif; ?>
