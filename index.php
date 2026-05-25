<?php
// index.php — página principal
require_once "config.php";    
include      "cabecalho.php"; 
include_once "funcoes.php";   

// Menu de navegação solicitado no Exercício 6
echo "<p><a href='index.php'>Contatos</a> | <a href='clientes.php'>Clientes</a> | <a href='produtos.php'>Produtos</a></p><hr>";

echo "<h2>Gerenciar Contatos</h2>";
echo "<p><a href='cadastro_contato.php'>+ Cadastrar Novo Contato</a></p>";

$contatos = obterContatos($pdo);
exibirTabelaContatos($contatos);
?>

</body>
</html>