<?php
    $tituloPagina = "Pagamento"; 
    include 'header.php'; 
?>

<section class="page-container">
    <div class="page-header">
        <h1>Finalizar Compra</h1>
        <p>Preencha seus dados para concluir o pedido.</p>
    </div>

    <div class="checkout-layout">

        <div class="checkout-form">
            <form id="payment-form">
                
                <h3>1. Dados Pessoais</h3>
                <div class="form-group">
                    <label for="full-name">Nome Completo</label>
                    <input type="text" id="full-name" required>
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="whatsapp">WhatsApp (com DDD)</label>
                    <input type="tel" id="whatsapp" placeholder="Ex: 11999998888" required>
                </div>

                <h3>2. Endereço de Entrega</h3>
                <div class="form-group">
                    <label for="cep">CEP</label>
                    <input type="text" id="cep" required>
                </div>
                <div class="form-group">
                    <label for="address">Endereço (Rua, Av.)</label>
                    <input type="text" id="address" required>
                </div>
                <div class="form-group split">
                    <div class="form-group">
                        <label for="number">Número</label>
                        <input type="text" id="number" required>
                    </div>
                    <div class="form-group">
                        <label for="complement">Complemento (Opc.)</label>
                        <input type="text" id="complement">
                    </div>
                </div>
                <div class="form-group">
                    <label for="neighborhood">Bairro</label>
                    <input type="text" id="neighborhood" required>
                </div>
                <div class="form-group split">
                    <div class="form-group">
                        <label for="city">Cidade</label>
                        <input type="text" id="city" required>
                    </div>
                    <div class="form-group">
                        <label for="state">Estado (UF)</label>
                        <input type="text" id="state" maxlength="2" required>
                    </div>
                </div>

                <h3>3. Método de Pagamento</h3>
                
                <div class="payment-method-tabs">
                    <div class="payment-tab active" data-method="card">
                        Cartão de Crédito
                    </div>
                    <div class="payment-tab" data-method="pix">
                        Pix
                    </div>
                </div>

                <div id="pix-content" class="payment-content hidden">
                    <p>Pague com Pix! Escaneie o QR Code abaixo com o app do seu banco:</p>
                    <img src="images/fake-qr-code.png" alt="Simulação de QR Code Pix" class="fake-qr-code"> 
                    <p>Ou copie o código (simulação):</p>
                    <input type="text" value="00020126330014br.gov.bcb.pix0111... (código falso)" readonly class="pix-copy-code">
                </div>

                <div id="card-content" class="payment-content active">
                    <div class="form-group">
                        <label for="card-name">Nome no Cartão</label>
                        <input type="text" id="card-name" placeholder="Como está no cartão" class="card-field">
                    </div>
                    <div class="form-group">
                        <label for="card-number">Número do Cartão</label>
                        <input type="text" id="card-number" placeholder="0000 0000 0000 0000" class="card-field">
                    </div>
                    <div class="form-group split">
                        <div class="form-group">
                            <label for="card-expiry">Validade (MM/AA)</label>
                            <input type="text" id="card-expiry" placeholder="MM/AA" class="card-field">
                        </div>
                        <div class="form-group">
                            <label for="card-cvv">CVV</label>
                            <input type="text" id="card-cvv" placeholder="123" class="card-field">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="card-installments">Opções de Parcelamento</label>
                        <select id="card-installments" class="form-control-select">
                            <option>Carregando...</option> 
                        </select>
                    </div>
                </div>
                </form>
        </div>

        <div class="cart-summary">
            <h2>Resumo do Pedido</h2>
            
            <div id="summary-items-list">
                </div>

            <div class="summary-line">
                <span>Subtotal</span>
                <span id="summary-subtotal">R$ 0,00</span>
            </div>
            
            <div class="summary-line discount hidden" id="discount-line">
                <span>Desconto</span>
                <span id="summary-discount">- R$ 0,00</span>
            </div>

            <div class="summary-line" id="shipping-line">
                <span>Entrega</span>
                <span id="summary-shipping">A calcular</span>
            </div>

            <div class="summary-line total">
                <span>Total</span>
                <span id="summary-total">R$ 0,00</span>
            </div>

            <button id="final-payment-btn" class="btn btn-primary btn-checkout">Finalizar e Pagar</button>
        </div>
    </div>
</section>

<?php
    include 'footer.php'; 
?>