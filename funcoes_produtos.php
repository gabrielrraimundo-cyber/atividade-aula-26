<?php
function obterProdutos(PDO $pdo): array {
    $stmt = $pdo->query('SELECT * FROM produtos ORDER BY nome');
    return $stmt->fetchAll();
}

function exibirTabelaProdutos(array $produtos): void {
    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr><th>Miniatura</th><th>Nome</th><th>Descrição</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($produtos as $produto) {
        $nome  = htmlspecialchars($produto['nome']);
        $desc  = htmlspecialchars($produto['descricao']);
        $preco = "R$ " . number_format($produto['preco'], 2, ',', '.');
        $estoque = (int)$produto['estoque'];

        $imgTag = "<i>Sem imagem</i>";
        if (!empty($produto['imagem']) && file_exists('uploads/' . $produto['imagem'])) {
            $imgTag = "<img src='uploads/" . htmlspecialchars($produto['imagem']) . "' width='50' height='50' style='object-fit: cover;'>";
        }

        $id = isset($produto['id']) ? (int)$produto['id'] : 0;
        $acaoEditar = $id > 0 ? "<a href='editar_produto.php?id={$id}'>Editar</a>" : "";

        echo "    <tr>\n";
        echo "      <td style='text-align: center;'>{$imgTag}</td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$desc}</td>\n";
        echo "      <td>{$preco}</td>\n";
        echo "      <td>{$estoque}</td>\n";
        echo "      <td>{$acaoEditar}</td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}

