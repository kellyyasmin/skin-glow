<?php
session_start();
$tituloPagina = "Finalizar Pedido";
include 'header.php';
require_once 'conexao.php'; // Garanta que a conexão com o banco está incluída

// =============================================================
// VALIDAÇÃO E PROCESSAMENTO DO PEDIDO
// =============================================================

$mensagem_sucesso = "";
$erros = [];

if (empty($_SESSION['carrinho'])) {
    // Redireciona se o carrinho estiver vazio
    header('Location: carrinho.php');
    exit();
}

// 1. Lógica de submissão do formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['finalizar_compra'])) {
    
    // a) Coleta e Sanitiza os dados do formulário
    $nome_cliente = filter_input(INPUT_POST, 'nome_cliente', FILTER_SANITIZE_STRING);
    $email_cliente = filter_input(INPUT_POST, 'email_cliente', FILTER_SANITIZE_EMAIL);
    $whatsapp = filter_input(INPUT_POST, 'whatsapp', FILTER_SANITIZE_STRING);
    $endereco_cep = filter_input(INPUT_POST, 'endereco_cep', FILTER_SANITIZE_STRING);
    $endereco_rua = filter_input(INPUT_POST, 'endereco_rua', FILTER_SANITIZE_STRING);
    $endereco_numero = filter_input(INPUT_POST, 'endereco_numero', FILTER_SANITIZE_STRING);
    $endereco_bairro = filter_input(INPUT_POST, 'endereco_bairro', FILTER_SANITIZE_STRING);
    $endereco_cidade = filter_input(INPUT_POST, 'endereco_cidade', FILTER_SANITIZE_STRING);
    $endereco_estado = filter_input(INPUT_POST, 'endereco_estado', FILTER_SANITIZE_STRING);
    
    // b) Validação básica
    if (empty($nome_cliente)) $erros[] = "O nome é obrigatório.";
    if (empty($endereco_rua)) $erros[] = "O endereço é obrigatório.";
    // ... adicione mais validações aqui, como CEP e email

    if (empty($erros)) {
        
        // 2. Cálculos Finais (Recalcula para segurança)
        $subtotal = 0;
        foreach ($_SESSION['carrinho'] as $item) {
            $subtotal += $item['preco'] * $item['quantidade'];
        }
        $frete = 15.00; // Frete fixo
        $desconto = 0.00; // Assumindo nenhum desconto por enquanto
        $total = $subtotal + $frete - $desconto;

        // 3. Inicia a transação no Banco de Dados (Para garantir que ou tudo salva, ou nada salva)
        $conn->begin_transaction();
        $sucesso_transacao = true;

        try {
            // =============================================================
            // PASSO A: INSERIR NA TABELA 'pedidos'
            // =============================================================
            $sql_pedido = "INSERT INTO pedidos 
                           (nome_cliente, email_cliente, whatsapp, endereco_cep, endereco_rua, endereco_numero, endereco_bairro, endereco_cidade, endereco_estado, subtotal, desconto, frete, total, data_pedido) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt_pedido = $conn->prepare($sql_pedido);
            $stmt_pedido->bind_param("sssssssddddd", 
                                        $nome_cliente, $email_cliente, $whatsapp, 
                                        $endereco_cep, $endereco_rua, $endereco_numero, $endereco_bairro, 
                                        $endereco_cidade, $endereco_estado, 
                                        $subtotal, $desconto, $frete, $total);
            
            if (!$stmt_pedido->execute()) {
                throw new Exception("Erro ao inserir pedido: " . $stmt_pedido->error);
            }
            
            // Pega o ID do pedido recém-inserido
            $ultimo_pedido_id = $conn->insert_id;

            // =============================================================
            // PASSO B: INSERIR NA TABELA 'pedido_itens'
            // =============================================================
            $sql_item = "INSERT INTO pedido_itens 
                         (pedido_id, produto_id, quantidade, preco_unitario) 
                         VALUES (?, ?, ?, ?)";
            $stmt_item = $conn->prepare($sql_item);

            foreach ($_SESSION['carrinho'] as $produto_id => $item) {
                $item_id = $item['id'];
                $quantidade = $item['quantidade'];
                $preco_unitario = $item['preco'];
                
                $stmt_item->bind_param("iiid", $ultimo_pedido_id, $item_id, $quantidade, $preco_unitario);
                
                if (!$stmt_item->execute()) {
                    throw new Exception("Erro ao inserir item " . $item['nome'] . ": " . $stmt_item->error);
                }
                
                // 🛑 LÓGICA DE BAIXA DE ESTOQUE (Se sua tabela 'produtos' tiver a coluna 'estoque')
                // Se a coluna for 'quantidade_estoque', ajuste o nome na query
                // $sql_estoque = "UPDATE produtos SET quantidade_estoque = quantidade_estoque - ? WHERE id = ?";
                // $stmt_estoque = $conn->prepare($sql_estoque);
                // $stmt_estoque->bind_param("ii", $quantidade, $item_id);
                // $stmt_estoque->execute();
            }

            // 4. Se tudo deu certo, comita (salva) a transação
            $conn->commit();
            
            // 5. Limpa o carrinho
            unset($_SESSION['carrinho']);
            
            // 6. Mensagem de Sucesso
            $mensagem_sucesso = "🎉 Pedido #{$ultimo_pedido_id} realizado com sucesso! Em breve entraremos em contato.";

        } catch (Exception $e) {
            // 7. Se algo deu errado, reverte a transação (rollback)
            $conn->rollback();
            $erros[] = "Erro ao finalizar o pedido. Tente novamente. Detalhe: " . $e->getMessage();
            $sucesso_transacao = false;
        }
    }
} 

// =============================================================
// CÁLCULO PARA EXIBIÇÃO NO RESUMO (Mesma lógica do carrinho.php)
// =============================================================
$subtotal_display = 0;
if (isset($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $item) {
        $subtotal_display += $item['preco'] * $item['quantidade'];
    }
}
$frete_display = (count($_SESSION['carrinho'] ?? []) > 0) ? 15.00 : 0.00;
$total_display = $subtotal_display + $frete_display;
$desconto_display = 0.00; // Para exibição
?>

<section class="page-container">
    <div class="page-header">
        <h1>Finalizar Pedido</h1>
        <p>Preencha os dados de envio para completar sua compra.</p>
    </div>

    <?php if (!empty($mensagem_sucesso)): ?>
        <div style="text-align: center; padding: 40px; background-color: var(--primary-pink); border-radius: 15px; margin-bottom: 30px;">
            <h2><?= $mensagem_sucesso ?></h2>
            <a href="produtos.php" class="btn btn-primary">Voltar para a Loja</a>
        </div>
    <?php else: ?>
        
        <?php if (!empty($erros)): ?>
            <div style="background-color: #fdd; color: #a00; border: 1px solid #a00; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                <strong>Corrija os seguintes erros:</strong>
                <ul>
                    <?php foreach ($erros as $erro) echo "<li>$erro</li>"; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="checkout-layout">
            
            <div class="checkout-form">
                <form method="POST" action="checkout.php">
                    <h3 style="color: var(--heading-color); border-bottom: 1px solid var(--primary-pink); padding-bottom: 10px;">Dados Pessoais e Envio</h3>

                    <div class="form-group">
                        <label for="nome_cliente">Nome Completo</label>
                        <input type="text" id="nome_cliente" name="nome_cliente" required value="<?= htmlspecialchars($_POST['nome_cliente'] ?? '') ?>">
                    </div>
                    <div class="form-group split">
                        <div class="form-group">
                            <label for="email_cliente">Email</label>
                            <input type="email" id="email_cliente" name="email_cliente" required value="<?= htmlspecialchars($_POST['email_cliente'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="whatsapp">Whatsapp</label>
                            <input type="text" id="whatsapp" name="whatsapp" placeholder="(XX) XXXXX-XXXX" value="<?= htmlspecialchars($_POST['whatsapp'] ?? '') ?>">
                        </div>
                    </div>

                    <h3 style="color: var(--heading-color); border-bottom: 1px solid var(--primary-pink); padding-bottom: 10px; margin-top: 30px;">Endereço de Entrega</h3>
                    
                    <div class="form-group split">
                        <div class="form-group">
                            <label for="endereco_cep">CEP</label>
                            <input type="text" id="endereco_cep" name="endereco_cep" placeholder="00000-000" required value="<?= htmlspecialchars($_POST['endereco_cep'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="endereco_estado">Estado</label>
                            <input type="text" id="endereco_estado" name="endereco_estado" required value="<?= htmlspecialchars($_POST['endereco_estado'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="endereco_rua">Rua / Avenida</label>
                        <input type="text" id="endereco_rua" name="endereco_rua" required value="<?= htmlspecialchars($_POST['endereco_rua'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group split">
                        <div class="form-group">
                            <label for="endereco_numero">Número</label>
                            <input type="text" id="endereco_numero" name="endereco_numero" required value="<?= htmlspecialchars($_POST['endereco_numero'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="endereco_bairro">Bairro</label>
                            <input type="text" id="endereco_bairro" name="endereco_bairro" required value="<?= htmlspecialchars($_POST['endereco_bairro'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="endereco_cidade">Cidade</label>
                        <input type="text" id="endereco_cidade" name="endereco_cidade" required value="<?= htmlspecialchars($_POST['endereco_cidade'] ?? '') ?>">
                    </div>
                    
                    <h3 style="color: var(--heading-color); border-bottom: 1px solid var(--primary-pink); padding-bottom: 10px; margin-top: 30px;">Método de Pagamento</h3>
                    
                    <div class="payment-method-tabs">
                        <div class="payment-tab active" data-tab="pix">PIX</div>
                        <div class="payment-tab" data-tab="cartao">Cartão</div>
                        <div class="payment-tab" data-tab="boleto">Boleto</div>
                    </div>
                    
                    <div class="payment-content" id="payment-pix">
                        <p>O PIX é gerado após a confirmação do pedido. Você receberá a chave/código no e-mail fornecido.</p>
                    </div>
                    <div class="payment-content hidden" id="payment-cartao">
                        <p>Simulação: O pagamento via cartão seria processado aqui. (Esta é apenas uma demonstração)</p>
                    </div>
                    <div class="payment-content hidden" id="payment-boleto">
                        <p>Simulação: O boleto será enviado para o seu e-mail após a finalização do pedido. (Esta é apenas uma demonstração)</p>
                    </div>

                    <button type="submit" name="finalizar_compra" class="btn btn-primary btn-checkout">
                        Finalizar Compra
                    </button>
                </form>
            </div>

            <div class="cart-summary">
                <h2>Seu Pedido</h2>
                <?php foreach ($_SESSION['carrinho'] as $item): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.95rem;">
                        <span><?= $item['quantidade'] ?>x <?= htmlspecialchars($item['nome']) ?></span>
                        <span style="font-weight: bold;">R$ <?= number_format($item['preco'] * $item['quantidade'], 2, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
                
                <div style="border-top: 1px solid var(--border-color); margin-top: 15px; padding-top: 15px;">
                    <div class="summary-line">
                        <span>Subtotal:</span>
                        <span>R$ <?= number_format($subtotal_display, 2, ',', '.') ?></span>
                    </div>
                    <div class="summary-line">
                        <span>Frete:</span>
                        <span>R$ <?= number_format($frete_display, 2, ',', '.') ?></span>
                    </div>
                    <div class="summary-line">
                        <span>Desconto:</span>
                        <span>R$ <?= number_format($desconto_display, 2, ',', '.') ?></span>
                    </div>
                    <div class="summary-line total">
                        <span>Total a Pagar:</span>
                        <span>R$ <?= number_format($total_display, 2, ',', '.') ?></span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('.payment-tab');
        const contents = document.querySelectorAll('.payment-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetId = tab.getAttribute('data-tab');

                // Remove 'active' de todas as abas e esconde todos os conteúdos
                tabs.forEach(t => t.classList.remove('active'));
                contents.forEach(c => c.classList.add('hidden'));

                // Adiciona 'active' à aba clicada e mostra o conteúdo alvo
                tab.classList.add('active');
                document.getElementById(`payment-${targetId}`).classList.remove('hidden');
            });
        });
    });
</script>

<?php include 'footer.php'; ?>