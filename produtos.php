<?php
require_once "config.php";
include "cabecalho.php";
include_once "funcoes_produtos.php";

echo "<p><a href='index.php'>Contatos</a> | <a href='clientes.php'>Clientes</a> | <a href='produtos.php'>Produtos</a></p><hr>";

echo "<h2>Gerenciar Produtos</h2>";
echo "<p><a href='cadastro_produto.php'>+ Cadastrar Novo Produto</a></p>";

$produtos = obterProdutos($pdo);
exibirTabelaProdutos($produtos);
?>
</body>
</html>