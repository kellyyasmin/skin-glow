/* eslint-disable no-undef */
/* eslint-disable no-unused-vars */

// A função principal agora é "async" para poder esperar o "fetch"
document.addEventListener('DOMContentLoaded', async () => {

    // --- CONSTANTES DE PROMOÇÃO ---
    const FIRST_PURCHASE_COUPON = "PRIMEIRA10"; // O código do cupom
    const DISCOUNT_PERCENTAGE = 0.10; // 10% de desconto

    // --- ARRAY DE PRODUTOS (AGORA VEM DO PHP) ---
    let products = []; // Inicia como um array vazio

    // =======================================================
    // NOVA FUNÇÃO PARA CARREGAR PRODUTOS DO PHP
    // =======================================================
    async function loadProductsFromPHP() {
        try {
            const response = await fetch('api/produtos.php');
            if (!response.ok) {
                throw new Error('Não foi possível carregar os produtos do servidor.');
            }
            products = await response.json(); // Preenche o array de produtos
        } catch (error) {
            console.error('Erro ao carregar produtos:', error);
        }
    }
    // =======================================================

    // --- SELETORES GERAIS ---
    const productGrid = document.querySelector('.product-grid');
    const searchInput = document.getElementById('search-bar');
    const noResultsMessage = document.getElementById('no-results');
    const cartButton = document.querySelector(".cart-icon-link");
    const cartCountIndicator = document.getElementById("cart-count"); // O ID do seu HTML original

    // --- SELETORES PÁGINA CARRINHO (carrinho.html) ---
    const cartPageItemsContainer = document.querySelector('.cart-items-list');
    const cartSummaryBox = document.querySelector('.cart-summary');
    const checkoutButtonPage = document.querySelector('.btn-checkout');
    const emptyCartMessage = document.getElementById('empty-cart-message');
    const calcShippingBtn = document.getElementById('calc-shipping-btn');
    const cepInputCart = document.getElementById('cep-input');
    const shippingResult = document.getElementById('shipping-result');

    // --- SELETORES CUPOM ---
    const couponInput = document.getElementById('coupon-input');
    const applyCouponBtn = document.getElementById('apply-coupon-btn');
    const couponResult = document.getElementById('coupon-result');
    const discountLine = document.getElementById('discount-line');
    const summaryDiscount = document.getElementById('summary-discount');

    // --- SELETORES PÁGINA PAGAMENTO (pagamento.html) ---
    const paymentForm = document.getElementById('payment-form');
    const finalPaymentBtn = document.getElementById('final-payment-btn');
    const summaryItemsList = document.getElementById('summary-items-list');
    
    // --- SELETORES COMUNS (Resumo) ---
    const summarySubtotal = document.getElementById('summary-subtotal');
    const summaryTotal = document.getElementById('summary-total');
    const shippingLine = document.getElementById('shipping-line');
    const summaryShipping = document.getElementById('summary-shipping');
    
    // --- ESTADO DO CARRINHO ---
    let cart = JSON.parse(localStorage.getItem("skinGlowCart")) || [];
    let shippingCost = parseFloat(localStorage.getItem("skinGlowShipping")) || 0;
    let discountPercentage = parseFloat(localStorage.getItem("skinGlowDiscount")) || 0; 


    // --- FUNÇÕES DE LÓGICA DO CARRINHO (O "Cérebro") ---
    
    const saveCartToLocalStorage = () => {
        localStorage.setItem("skinGlowCart", JSON.stringify(cart));
    };

    const saveShippingToLocalStorage = (cost) => {
        localStorage.setItem("skinGlowShipping", cost.toString());
    };

    const saveDiscountToLocalStorage = (percentage) => {
        localStorage.setItem("skinGlowDiscount", percentage.toString());
    };

    const addToCart = (product) => {
        const existingProductIndex = cart.findIndex(item => item.id === product.id);
        if (existingProductIndex > -1) {
            cart[existingProductIndex].quantity += 1;
        } else {
            // Adiciona o produto completo (importante)
            cart.push({ 
                id: product.id, 
                name: product.name, 
                price: product.price, 
                image: product.image, 
                quantity: 1 
            });
        }
        saveCartToLocalStorage();
        updateHeaderCount();
        
        // CORRIGIDO para o nome certo do arquivo
        window.location.href = 'carrinho.php'; 
    };

    const removeFromCart = (productId) => {
        cart = cart.filter(item => item.id !== productId);
        saveCartToLocalStorage();
    };
    
    const updateQuantity = (productId, newQuantity) => {
        if (newQuantity <= 0) { 
            newQuantity = 1; // Mantém em 1
        }
        const productIndex = cart.findIndex(item => item.id === productId);
        if (productIndex > -1) {
            cart[productIndex].quantity = newQuantity;
        }
        saveCartToLocalStorage();
    };

    // FUNÇÃO DE CHECKOUT (WHATSAPP)
    const handleCheckout = () => {
        if (cart.length === 0) {
            alert("Seu carrinho está vazio!");
            return;
        }
        const formData = {
            name: document.getElementById('full-name').value,
            email: document.getElementById('email').value,
            whatsapp: document.getElementById('whatsapp').value,
            cep: document.getElementById('cep').value,
            address: document.getElementById('address').value,
            number: document.getElementById('number').value,
            complement: document.getElementById('complement').value,
            neighborhood: document.getElementById('neighborhood').value,
            city: document.getElementById('city').value,
            state: document.getElementById('state').value,
        };
        
        let message = `Olá, Skin Glow! Gostaria de fazer um novo pedido:\n\n`;
        message += `*DADOS DO CLIENTE:*\n`;
        message += `Nome: ${formData.name}\n`;
        message += `E-mail: ${formData.email}\n`;
        message += `WhatsApp: ${formData.whatsapp}\n\n`;
        message += `*ENDEREÇO DE ENTREGA:*\n`;
        message += `Rua: ${formData.address}, Nº ${formData.number} ${formData.complement ? `(${formData.complement})` : ''}\n`;
        message += `Bairro: ${formData.neighborhood}\n`;
        message += `Cidade: ${formData.city} - ${formData.state}\n`;
        message += `CEP: ${formData.cep}\n\n`;
        message += `*PRODUTOS:*\n`;

        let subtotal = 0;
        cart.forEach(item => {
            message += `${item.quantity}x - ${item.name} (R$ ${parseFloat(item.price).toFixed(2).replace('.',',')})\n`;
            subtotal += item.price * item.quantity;
        });

        message += `\nSubtotal: R$ ${subtotal.toFixed(2).replace('.',',')}`;

        const discountAmount = subtotal * discountPercentage;
        if (discountAmount > 0) {
            message += `\nDesconto (${discountPercentage * 100}%): -R$ ${discountAmount.toFixed(2).replace('.',',')}`;
        }

        if (shippingCost > 0) {
            message += `\nFrete: R$ ${shippingCost.toFixed(2).replace('.',',')}`;
        } else {
            message += `\nFrete: A combinar`;
        }
        
        const total = (subtotal - discountAmount) + shippingCost;
        message += `\n*Total do Pedido: R$ ${total.toFixed(2).replace('.',',')}*`;
        message += `\n\nAguardo confirmação e dados para pagamento.`;
        
        const whatsappNumber = "5511999998888"; // IMPORTANTE: Substitua pelo seu número
        const whatsappUrl = `https://api.whatsapp.com/send?phone=${whatsappNumber}&text=${encodeURIComponent(message)}`;
        
        cart = [];
        shippingCost = 0;
        discountPercentage = 0; 
        saveCartToLocalStorage();
        saveShippingToLocalStorage(0);
        saveDiscountToLocalStorage(0); 
        
        window.open(whatsappUrl, '_blank');
        
        alert("Pedido enviado! Você será redirecionado para o WhatsApp para finalizar.");
        window.location.href = 'index.php'; // CORRIGIDO para index.php
    };

    // --- FUNÇÕES DE ATUALIZAÇÃO VISUAL (UI) ---

    // Atualiza o "0" no Header
    const updateHeaderCount = () => {
        if (!cartCountIndicator) return;
        let totalItems = 0;
        cart.forEach(item => {
            totalItems += item.quantity;
        });
        cartCountIndicator.textContent = totalItems;

        if (totalItems > 0) {
            cartCountIndicator.classList.remove('hidden');
        } else {
            cartCountIndicator.classList.add('hidden');
        }
    };

    // Calcula e exibe o resumo (usado em 2 páginas)
    const updateSummaryUI = () => {
        let subtotal = 0;
        cart.forEach(item => {
            subtotal += item.price * item.quantity;
        });

        const discountAmount = subtotal * discountPercentage;
        const total = (subtotal - discountAmount) + shippingCost;
        const subtotalString = subtotal.toFixed(2).replace('.', ',');
        const totalString = total.toFixed(2).replace('.', ',');

        if (summarySubtotal) summarySubtotal.textContent = `R$ ${subtotalString}`;
        if (summaryTotal) summaryTotal.textContent = `R$ ${totalString}`;

        if (shippingLine) {
            if (shippingCost > 0) {
                if(summaryShipping) summaryShipping.textContent = `R$ ${shippingCost.toFixed(2).replace('.',',')}`;
                shippingLine.classList.remove('hidden');
            } else {
                if(summaryShipping) summaryShipping.textContent = `A calcular`;
                if (paymentForm) { 
                    shippingLine.classList.remove('hidden');
                } else { 
                    shippingLine.classList.add('hidden');
                }
            }
        }

        if (discountAmount > 0) {
            if(summaryDiscount) summaryDiscount.textContent = `- R$ ${discountAmount.toFixed(2).replace('.',',')}`;
            if(discountLine) discountLine.classList.remove('hidden');
        } else {
            if(discountLine) discountLine.classList.add('hidden');
        }

        if (summaryItemsList) {
            summaryItemsList.innerHTML = "";
            cart.forEach(item => {
                summaryItemsList.innerHTML += `
                    <div class="summary-item">
                        <span>${item.quantity}x ${item.name}</span>
                        <span>R$ ${(item.price * item.quantity).toFixed(2).replace('.',',')}</span>
                    </div>
                `;
            });
        }
    };

    // Desenha os itens na PÁGINA CARRINHO (carrinho.html)
    const loadCartPage = () => {
        if (!cartPageItemsContainer) return; 

        if (cart.length === 0) {
            if(emptyCartMessage) emptyCartMessage.classList.remove('hidden');
            if(cartSummaryBox) cartSummaryBox.classList.add('hidden');
            cartPageItemsContainer.innerHTML = "";
        } else {
            if(emptyCartMessage) emptyCartMessage.classList.add('hidden');
            if(cartSummaryBox) cartSummaryBox.classList.remove('hidden');
            
            cartPageItemsContainer.innerHTML = ""; 
            
            cart.forEach(item => {
                cartPageItemsContainer.innerHTML += `
                    <div class="cart-item">
                        <img src="${item.image}" alt="${item.name}">
                        <div class="cart-item-info">
                            <h3>${item.name}</h3>
                            <p>R$ ${parseFloat(item.price).toFixed(2).replace('.', ',')}</p>
                            <button class="btn-remove" data-id="${item.id}">Remover</button>
                        </div>
                        <div class="cart-item-quantity">
                            <div class="quantity-stepper">
                                <button class="btn-quantity minus" data-id="${item.id}" data-action="decrease">-</button>
                                <input type="number" value="${item.quantity}" min="1" class="quantity-input" data-id="${item.id}">
                                <button class="btn-quantity plus" data-id="${item.id}" data-action="increase">+</button>
                            </div>
                        </div>
                    </div>
                `;
            });
        }
        updateSummaryUI(); // Calcula o total
    };


    // --- EVENT LISTENERS (Ouvintes de Ação) ---

    // Lógica da página de PRODUTOS (produtos.html)
    if (productGrid) {
        function displayProducts(productsToDisplay) {
            productGrid.innerHTML = ''; 
            if (productsToDisplay.length === 0) {
                if(noResultsMessage) noResultsMessage.classList.remove('hidden'); 
            } else {
                if(noResultsMessage) noResultsMessage.classList.add('hidden'); 
            }
            productsToDisplay.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card'; 
                const formattedPrice = `R$ ${product.price.toFixed(2).replace('.', ',')}`;
                
                productCard.innerHTML = `
                    <div class="img-container">
                        <img src="${product.image}" alt="${product.name}">
                    </div>
                    <h3>${product.name}</h3>
                    <p>${product.description}</p>
                    <div class="price">${formattedPrice}</div>
                    <button class="btn btn-primary btn-add-to-cart" 
                        data-id="${product.id}" data-name="${product.name}" 
                        data-price="${product.price}" data-image="${product.image}">
                        Adicionar ao Carrinho
                    </button> 
                `;
                productGrid.appendChild(productCard);
            });
        }
        if(searchInput) {
            searchInput.addEventListener('input', (e) => {
                const searchTerm = e.target.value.toLowerCase(); 
                const filteredProducts = products.filter(p => p.name.toLowerCase().includes(searchTerm) || p.description.toLowerCase().includes(searchTerm));
                displayProducts(filteredProducts);
            });
        }
        productGrid.addEventListener('click', (e) => {
            if (e.target.classList.contains('btn-add-to-cart')) { 
                const productData = e.target.dataset;
                // Encontra o produto no array "products" principal
                const product = products.find(p => p.id === productData.id);
                if(product) {
                    addToCart(product);
                }
            }
        });
        
        // Exibe os produtos (que foram carregados do PHP)
        displayProducts(products);
    }
    
    // Lógica da PÁGINA DO CARRINHO (carrinho.html)
    if (cartPageItemsContainer) {
        
        cartPageItemsContainer.addEventListener('click', (e) => {
            const target = e.target;
            
            if (target.classList.contains('btn-remove')) {
                removeFromCart(target.dataset.id);
                updateHeaderCount();
                loadCartPage(); 
            }
            if (target.classList.contains('btn-quantity')) {
                const productId = target.dataset.id;
                const action = target.dataset.action;
                const input = target.closest('.cart-item-quantity').querySelector('.quantity-input');
                let currentQuantity = parseInt(input.value);
                if (action === 'increase') { currentQuantity++; } 
                else if (action === 'decrease') { currentQuantity--; }
                updateQuantity(productId, currentQuantity);
                updateHeaderCount();
                loadCartPage(); 
            }
        });

        cartPageItemsContainer.addEventListener('change', (e) => {
            if (e.target.classList.contains('quantity-input')) {
                const productId = e.target.dataset.id;
                const newQuantity = parseInt(e.target.value);
                updateQuantity(productId, newQuantity);
                updateHeaderCount();
                loadCartPage(); 
            }
        });
        
        if (checkoutButtonPage) {
            checkoutButtonPage.addEventListener('click', () => {
                // CORRIGIDO para o nome certo do arquivo
                window.location.href = 'pagamento.php'; 
            });
        }

        if (calcShippingBtn) {
            calcShippingBtn.addEventListener('click', () => {
                const cep = cepInputCart.value.replace(/\D/g, ''); 
                if (cep.length !== 8) {
                    alert("Por favor, digite um CEP válido com 8 dígitos.");
                    return;
                }
                shippingResult.classList.remove('hidden');
                shippingResult.innerHTML = `Calculando...`;
                
                setTimeout(() => {
                    const randomFreight = Math.random() * 20 + 10; 
                    shippingCost = randomFreight;
                    saveShippingToLocalStorage(shippingCost); 
                    shippingResult.innerHTML = `Frete: <strong>R$ ${shippingCost.toFixed(2).replace('.', ',')}</strong>`;
                    updateSummaryUI(); 
                }, 1000); 
            });
        }

        if (applyCouponBtn) {
            applyCouponBtn.addEventListener('click', () => {
                const code = couponInput.value.trim().toUpperCase();
                const hasUsedCoupon = localStorage.getItem('hasUsedCoupon') === 'true';

                couponResult.classList.remove('hidden', 'success', 'error');

                if (hasUsedCoupon) {
                    couponResult.innerHTML = "Cupom de primeira compra já utilizado.";
                    couponResult.classList.add('error');
                    return;
                }

                if (code === FIRST_PURCHASE_COUPON) {
                    discountPercentage = DISCOUNT_PERCENTAGE;
                    saveDiscountToLocalStorage(discountPercentage);
                    localStorage.setItem('hasUsedCoupon', 'true'); 
                    couponResult.innerHTML = `Cupom ${code} aplicado!`;
                    couponResult.classList.add('success');
                } else {
                    couponResult.innerHTML = "Cupom inválido.";
                    couponResult.classList.add('error');
                }
                updateSummaryUI(); // Recalcula o total
            });
        }
        
        loadCartPage(); 
    }

    // Lógica da PÁGINA DE PAGAMENTO (pagamento.html)
    if (paymentForm) {
        updateSummaryUI(); // Carrega o resumo

        finalPaymentBtn.addEventListener('click', (e) => {
            e.preventDefault(); 
            if (paymentForm.checkValidity() === false) {
                alert("Por favor, preencha todos os dados obrigatórios.");
                paymentForm.reportValidity();
                return;
            }
            handleCheckout(); // Chama a função do WhatsApp
        });
        
        const cepInputPayment = document.getElementById('cep');
        if (cepInputPayment) {
            cepInputPayment.addEventListener('blur', async () => {
                const cep = cepInputPayment.value.replace(/\D/g, '');
                if (cep.length !== 8) return;
                try {
                    const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
                    const data = await response.json();
                    if (!data.erro) {
                        document.getElementById('address').value = data.logradouro;
                        document.getElementById('neighborhood').value = data.bairro;
                        document.getElementById('city').value = data.localidade;
                        document.getElementById('state').value = data.uf;
                        document.getElementById('number').focus(); 
                    }
                } catch (error) { console.error("Erro ao buscar CEP:", error); }
            });
        }
    }

    // Lógica dos CARROSSÉIS (Splide)
    var imageCarousel = document.getElementById('image-carousel');
    if (imageCarousel && typeof Splide !== 'undefined') {
        new Splide('#image-carousel', { type: 'loop', autoplay: true, interval: 3000, speed: 800 }).mount();
    }
    var testimonialsCarousel = document.getElementById('testimonials-carousel');
    if (testimonialsCarousel && typeof Splide !== 'undefined') {
        new Splide('#testimonials-carousel', {
            type: 'loop', autoplay: true, interval: 4000, speed: 800, perPage: 3, gap: '1.5rem', pagination: false,
            breakpoints: { 992: { perPage: 2 }, 576: { perPage: 1 } }
        }).mount();
    }
    
    // --- INICIALIZAÇÃO ---
    // (Aguardamos o 'await' antes de fazer o resto)
    
    await loadProductsFromPHP(); // <-- ESPERA O PHP CARREGAR
    
    // Agora que 'products' está preenchido, podemos rodar o resto...
    updateHeaderCount(); // Atualiza o "0" no header

    // Se estivermos na página de produtos, exibe eles
    if (productGrid) {
        displayProducts(products);
    }
    
});