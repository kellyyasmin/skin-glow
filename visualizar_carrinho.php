<?php
// ATENÇÃO: Verifique se este nome de arquivo de conexão está correto!
require_once 'conexao.php'; 
session_start();

// Redireciona se o usuário não estiver logado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$subtotal_carrinho = 0.00;
$total_pedido = 0.00; 

// ----------------------------------------------------
// PASSO 1: ENCONTRAR O CARRINHO ATIVO DO USUÁRIO
// ----------------------------------------------------
$sql_carrinho = "SELECT id_pedido FROM pedidos WHERE id_usuario = ? AND status = 'Carrinho' LIMIT 1";
$stmt_carrinho = $conn->prepare($sql_carrinho);
$stmt_carrinho->bind_param("i", $id_usuario);
$stmt_carrinho->execute();
$result_carrinho = $stmt_carrinho->get_result();

if ($result_carrinho->num_rows === 0) {
    // Se não houver carrinho, exibe uma mensagem e define o ID como NULL
    $id_carrinho_ativo = null;
} else {
    $carrinho = $result_carrinho->fetch_assoc();
    $id_carrinho_ativo = $carrinho['id_pedido'];
}

// ----------------------------------------------------
// PASSO 2: BUSCAR ITENS DO CARRINHO (JOIN em pedidos e produtos)
// ----------------------------------------------------
$itens_carrinho = [];
if ($id_carrinho_ativo) {
    // Faz um JOIN para buscar dados do produto e a quantidade/preço do item do pedido
    $sql_itens = "
        SELECT 
            pi.id_produto, 
            pi.quantidade, 
            pi.preco_unitario,
            p.nome AS nome_produto, 
            p.url_imagem
        FROM pedido_itens pi
        JOIN produtos p ON pi.id_produto = p.id_produto
        WHERE pi.id_pedido = ?";
        
    $stmt_itens = $conn->prepare($sql_itens);
    $stmt_itens->bind_param("i", $id_carrinho_ativo);
    $stmt_itens->execute();
    $result_itens = $stmt_itens->get_result();
    
    // Calcula o total e armazena os itens
    while ($item = $result_itens->fetch_assoc()) {
        $subtotal_item = $item['quantidade'] * $item['preco_unitario'];
        $subtotal_carrinho += $subtotal_item;
        $itens_carrinho[] = $item;
    }
}
// O valor total do pedido pode incluir frete, mas aqui usaremos o subtotal como total simples.
$total_pedido = $subtotal_carrinho; 

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title>Meu Carrinho de Compras</title>
    </head>
<body>

<div class="container">
    <h2>Seu Carrinho de Compras</h2>
    
    <?php if (!$id_carrinho_ativo || count($itens_carrinho) === 0): ?>
        <p class="empty-message">Seu carrinho está vazio! <a href="produtos.php">Voltar às compras</a>.</p>
    <?php else: ?>
    
    <div class="cart-details">
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço Unitário</th>
                    <th>Quantidade</th>
                    <th>Subtotal</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens_carrinho as $item): 
                    $subtotal_item = $item['quantidade'] * $item['preco_unitario'];
                ?>
                <tr>
                    <td class="product-info">
                        <img src="<?php echo htmlspecialchars($item['url_imagem']); ?>" alt="<?php echo htmlspecialchars($item['nome_produto']); ?>" class="product-thumb">
                        <span><?php echo htmlspecialchars($item['nome_produto']); ?></span>
                    </td>
                    <td>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
                    <td>
                        <?php echo $item['quantidade']; ?>
                        </td>
                    <td>R$ <?php echo number_format($subtotal_item, 2, ',', '.'); ?></td>
                    <td>
                        <a href="carrinho.php?acao=remover_item_total&id=<?php echo $item['id_produto']; ?>">Remover</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="cart-summary">
            <h3>Resumo do Pedido</h3>
            <p>Subtotal: <span>R$ <?php echo number_format($subtotal_carrinho, 2, ',', '.'); ?></span></p>
            <p>Frete: <span>A calcular</span></p>
            <p class="total-price">Total: <span>R$ <?php echo number_format($total_pedido, 2, ',', '.'); ?></span></p>
            
            <a href="checkout.php" class="checkout-button">Finalizar Compra</a>
        </div>
    </div>
    
    <?php endif; ?>
    
</div>

</body>
</html>

<td>
    <a href="carrinho.php?acao=remove&id=<?php echo $item['id_produto']; ?>">-</a>
    <?php echo $item['quantidade']; ?>
    <a href="carrinho.php?acao=add&id=<?php echo $item['id_produto']; ?>">+</a>
    |
    <a href="carrinho.php?acao=excluir&id=<?php echo $item['id_produto']; ?>">Excluir</a>
</td>
