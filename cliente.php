<?php
require_once "config.php";
include "cabecalho.php";
include_once "funcoes_clientes.php";

echo "<p><a href='index.php'>Contatos</a> | <a href='clientes.php'>Clientes</a> | <a href='produtos.php'>Produtos</a></p><hr>";

echo "<h2>Gerenciar Clientes</h2>";
echo "<p><a href='cadastro_cliente.php'>+ Cadastrar Novo Cliente</a></p>";

$clientes = obterClientes($pdo);
exibirTabelaClientes($clientes);
?>
</body>
</html>