<?php
// carrinho.php - Lógica de Adicionar/Remover/Excluir Itens do Carrinho
session_start();
require_once 'conexao.php'; 

// Redireciona se não estiver logado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$acao = $_GET['acao'] ?? ''; 
$id_produto = (int)($_GET['id'] ?? 0); 

if ($id_produto === 0) {
    header("Location: visualizar_carrinho.php"); 
    exit();
}

// Início da Transação (Segurança: garantir que a lógica de banco de dados seja atômica)
$conn->begin_transaction();
$redirect_url = "visualizar_carrinho.php"; 

try {
    // PASSO 1: ENCONTRAR OU CRIAR O CARRINHO ATIVO DO USUÁRIO
    $id_pedido = null;
    $sql_carrinho = "SELECT id_pedido FROM pedidos WHERE id_usuario = ? AND status = 'Carrinho' LIMIT 1";
    $stmt_carrinho = $conn->prepare($sql_carrinho);
    $stmt_carrinho->bind_param("i", $id_usuario);
    $stmt_carrinho->execute();
    $result_carrinho = $stmt_carrinho->get_result();

    if ($result_carrinho->num_rows > 0) {
        $carrinho = $result_carrinho->fetch_assoc();
        $id_pedido = $carrinho['id_pedido'];
    } else {
        if ($acao === 'add') {
            $sql_novo_pedido = "INSERT INTO pedidos (id_usuario, status, valor_total) VALUES (?, 'Carrinho', 0.00)";
            $stmt_novo_pedido = $conn->prepare($sql_novo_pedido);
            $stmt_novo_pedido->bind_param("i", $id_usuario); 
            $stmt_novo_pedido->execute();
            $id_pedido = $conn->insert_id;
        } else {
            throw new Exception("Carrinho não existe.");
        }
    }

    // PASSO 2: EXECUTAR A AÇÃO
    if ($id_pedido) {
        // Busca o preço e a quantidade atual do item antes de qualquer modificação
        $sql_item_atual = "SELECT pi.quantidade, p.preco FROM pedido_itens pi JOIN produtos p ON pi.id_produto = p.id_produto WHERE pi.id_pedido = ? AND pi.id_produto = ?";
        $stmt_item_atual = $conn->prepare($sql_item_atual);
        $stmt_item_atual->bind_param("ii", $id_pedido, $id_produto);
        $stmt_item_atual->execute();
        $result_item_atual = $stmt_item_atual->get_result();
        $item_existe = $result_item_atual->num_rows > 0;
        
        $preco_unitario = 0.00;
        $quantidade_atual = 0;
        if ($item_existe) {
             // Redefine o ponteiro para o início antes de buscar novamente
             $result_item_atual->data_seek(0); 
             $item_data = $result_item_atual->fetch_assoc();
             $preco_unitario = $item_data['preco'];
             $quantidade_atual = $item_data['quantidade'];
        } else {
             // Se o item não existe, precisa buscar o preço se for uma ação 'add'
             $sql_preco = "SELECT preco FROM produtos WHERE id_produto = ?";
             $stmt_preco = $conn->prepare($sql_preco);
             $stmt_preco->bind_param("i", $id_produto);
             $stmt_preco->execute();
             $result_preco = $stmt_preco->get_result();
             if ($result_preco->num_rows > 0) {
                 $preco_unitario = $result_preco->fetch_assoc()['preco'];
             }
        }
    
        switch ($acao) {
            case 'add':
                if ($item_existe) {
                    $sql_update = "UPDATE pedido_itens SET quantidade = quantidade + 1, preco_unitario = ? WHERE id_pedido = ? AND id_produto = ?";
                    $stmt_update = $conn->prepare($sql_update);
                    $stmt_update->bind_param("dii", $preco_unitario, $id_pedido, $id_produto);
                    $stmt_update->execute();
                } else {
                    $sql_insert = "INSERT INTO pedido_itens (id_pedido, id_produto, quantidade, preco_unitario) VALUES (?, ?, 1, ?)";
                    $stmt_insert = $conn->prepare($sql_insert);
                    $stmt_insert->bind_param("iid", $id_pedido, $id_produto, $preco_unitario);
                    $stmt_insert->execute();
                }
                $redirect_url = "produtos.php?sucesso=adicionado";
                break;

            case 'remove':
                if ($item_existe && $quantidade_atual > 1) {
                    $sql_remove = "UPDATE pedido_itens SET quantidade = quantidade - 1 WHERE id_pedido = ? AND id_produto = ?";
                    $stmt_remove = $conn->prepare($sql_remove);
                    $stmt_remove->bind_param("ii", $id_pedido, $id_produto);
                    $stmt_remove->execute();
                } else if ($item_existe && $quantidade_atual === 1) {
                    // Se for remover o último, exclui o item
                    $acao = 'excluir'; 
                    goto executar_exclusao; 
                }
                break;

            case 'excluir':
                executar_exclusao: 
                if ($item_existe) {
                    $sql_excluir = "DELETE FROM pedido_itens WHERE id_pedido = ? AND id_produto = ?";
                    $stmt_excluir = $conn->prepare($sql_excluir);
                    $stmt_excluir->bind_param("ii", $id_pedido, $id_produto);
                    $stmt_excluir->execute();
                }
                break;
                
            default:
                $redirect_url = "visualizar_carrinho.php?msg=acao_invalida";
                break;
        }

        // PASSO 3: RECALCULAR O VALOR TOTAL DO PEDIDO
        $sql_total = "SELECT SUM(quantidade * preco_unitario) AS novo_total FROM pedido_itens WHERE id_pedido = ?";
        $stmt_total = $conn->prepare($sql_total);
        $stmt_total->bind_param("i", $id_pedido);
        $stmt_total->execute();
        $novo_total = $stmt_total->get_result()->fetch_assoc()['novo_total'] ?? 0.00;
        
        $sql_update_total = "UPDATE pedidos SET valor_total = ? WHERE id_pedido = ?";
        $stmt_update_total = $conn->prepare($sql_update_total);
        $stmt_update_total->bind_param("di", $novo_total, $id_pedido);
        $stmt_update_total->execute();
        
        // Se o carrinho estiver vazio após a exclusão, remove o pedido
        if ($novo_total === 0.00) {
             $sql_limpa_carrinho = "DELETE FROM pedidos WHERE id_pedido = ?";
             $stmt_limpa = $conn->prepare($sql_limpa_carrinho);
             $stmt_limpa->bind_param("i", $id_pedido);
             $stmt_limpa->execute();
        }
    }
    
    $conn->commit();

} catch (Exception $e) {
    $conn->rollback();
    $redirect_url = "visualizar_carrinho.php?erro=" . urlencode("Falha no carrinho: " . $e->getMessage());
}

$conn->close();
header("Location: " . $redirect_url);
exit();
?>