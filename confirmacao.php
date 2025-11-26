<?php
// Inclui conexão e inicia a sessão
session_start();
require_once 'conexao.php'; 
// Include header (assumindo que você tem um header.php)
// include 'header.php'; 

// Redireciona se o usuário não estiver logado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// 1. OBTÉM O ID DO PEDIDO DA URL
$id_pedido = (int)($_GET['pedido'] ?? 0);
$id_usuario = $_SESSION['id_usuario'];

if ($id_pedido === 0) {
    header("Location: index.php"); // Redireciona se não houver ID de pedido
    exit();
}

$pedido = null;
$itens_pedido = [];

// 2. BUSCAR DETALHES DO PEDIDO (GARANTINDO QUE PERTENCE AO USUÁRIO)
$sql_pedido = "SELECT id_pedido, valor_total, data_pedido, status 
               FROM pedidos 
               WHERE id_pedido = ? AND id_usuario = ? AND status != 'Carrinho'";
$stmt_pedido = $conn->prepare($sql_pedido);
$stmt_pedido->bind_param("ii", $id_pedido, $id_usuario);
$stmt_pedido->execute();
$result_pedido = $stmt_pedido->get_result();

if ($result_pedido->num_rows > 0) {
    $pedido = $result_pedido->fetch_assoc();
    
    // 3. BUSCAR ITENS DO PEDIDO
    $sql_itens = "
        SELECT 
            pi.quantidade, 
            pi.preco_unitario,
            p.nome AS nome_produto, 
            p.url_imagem
        FROM pedido_itens pi
        JOIN produtos p ON pi.id_produto = p.id_produto
        WHERE pi.id_pedido = ?";
        
    $stmt_itens = $conn->prepare($sql_itens);
    $stmt_itens->bind_param("i", $id_pedido);
    $stmt_itens->execute();
    $result_itens = $stmt_itens->get_result();
    
    while ($item = $result_itens->fetch_assoc()) {
        $itens_pedido[] = $item;
    }

} else {
    // Pedido não existe ou não é do usuário, ou ainda está como 'Carrinho'
    header("Location: index.php?erro=pedido_nao_encontrado");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title>Confirmação do Pedido #<?php echo $id_pedido; ?></title>
    </head>
<body>

<div class="container confirmation-page">
    <div class="confirmation-header">
        <h1>✅ Pedido Confirmado!</h1>
        <p>Obrigado por sua compra! Seu pedido foi processado com sucesso.</p>
    </div>
    
    <div class="order-summary">
        <h2>Detalhes do Pedido #<?php echo $pedido['id_pedido']; ?></h2>
        <p><strong>Data:</strong> <?php echo date('d/m/Y H:i:s', strtotime($pedido['data_pedido'])); ?></p>
        <p><strong>Status:</strong> <span class="status-<?php echo strtolower($pedido['status']); ?>"><?php echo $pedido['status']; ?></span></p>
        <p><strong>Total Pago:</strong> R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?></p>
        
        <h3>Itens Comprados</h3>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço Un.</th>
                    <th>Qtd</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens_pedido as $item): 
                    $subtotal_item = $item['quantidade'] * $item['preco_unitario'];
                ?>
                <tr>
                    <td class="product-name">
                        <img src="<?php echo htmlspecialchars($item['url_imagem']); ?>" alt="" class="item-thumb">
                        <?php echo htmlspecialchars($item['nome_produto']); ?>
                    </td>
                    <td>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
                    <td><?php echo $item['quantidade']; ?></td>
                    <td>R$ <?php echo number_format($subtotal_item, 2, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="summary-total">
            Total Geral: R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?>
        </div>
    </div>
    
    <div class="next-steps">
        <p>Você receberá um e-mail com os detalhes de rastreio em breve.</p>
        <a href="produtos.php" class="btn-continue">Continuar Comprando</a>
    </div>
</div>

</body>
</html>