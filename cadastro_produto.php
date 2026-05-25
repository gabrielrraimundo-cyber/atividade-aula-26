<?php
require_once "config.php";
include "cabecalho.php";

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco     = str_replace(',', '.', trim($_POST['preco'] ?? '')); // converte vírgula decimal para ponto
    $estoque   = trim($_POST['estoque'] ?? '');
    $nomeArquivo = null;

    // Validações numéricas básicas
    if (empty($nome) || $preco === '' || $estoque === '') {
        $erro = "Os campos Nome, Preço e Estoque são obrigatórios.";
    } elseif (!is_numeric($preco) || $preco < 0) {
        $erro = "O preço deve ser um número positivo.";
    } elseif (!filter_var($estoque, FILTER_VALIDATE_INT) && $estoque !== '0' || $estoque < 0) {
        $erro = "O estoque deve ser um número inteiro não negativo.";
    } else {
        // Tratamento de Upload de Imagem
        if (!empty($_FILES['imagem']['name'])) {
            $extensao  = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $permitidos = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array(strtolower($extensao), $permitidos)) {
                $erro = 'Tipo de imagem não permitido. Use JPG, JPEG, PNG ou WEBP.';
            } else {
                // garante que a pasta uploads exista
                if (!is_dir('uploads')) {
                    @mkdir('uploads');
                }

                $nomeArquivo = uniqid('prod_') . '.' . $extensao;
                $destino = 'uploads/' . $nomeArquivo;

                if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                    $erro = 'Falha ao salvar o arquivo enviado.';
                }
            }
        }


        // Persistência caso não haja erro no Upload
        if (empty($erro)) {
            $stmt = $pdo->prepare('INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nome, $descricao, $preco, $estoque, $nomeArquivo]);
            header('Location: produtos.php');
            exit;
        }
    }
}
?>

<h2>Cadastrar Novo Produto</h2>

<?php if (!empty($erro)): ?>
    <p style="color: red;"><?php echo $erro; ?></p>
<?php endif; ?>

<form action="" method="POST" enctype="multipart/form-data">
    <label>Nome do Produto:</label><br>
    <input type="text" name="nome"><br><br>
    
    <label>Descrição:</label><br>
    <textarea name="descricao" rows="4" cols="30"></textarea><br><br>
    
    <label>Preço (ex: 1250.50):</label><br>
    <input type="text" name="preco" placeholder="0.00"><br><br>
    
    <label>Quantidade em Estoque:</label><br>
    <input type="number" name="estoque" min="0"><br><br>
    
    <label>Imagem do Produto:</label><br>
    <input type="file" name="imagem"><br><br>
    
    <button type="submit">Salvar Produto</button>
</form>

<br>
<a href="produtos.php">Voltar para a Listagem</a>
</body>
</html>