<?php
    // Inicia a sessão
    session_start();
    
    // Corrigido: Declaração da variável de título ANTES da inclusão
    $tituloPagina = "Nossos Produtos"; 
    include 'header.php'; 

    // 1. INCLUIR A CONEXÃO COM O BANCO DE DADOS
    require_once 'conexao.php'; 
    
    // VARIÁVEIS DE CONFIGURAÇÃO DA TABELA
    $coluna_descricao = 'descricao'; 
    
    // CORREÇÃO DEFINITIVA: O nome da coluna no BD é 'quantidade_estoque', conforme sua tabela.
    // Se este nome der erro AGORA, o problema é na estrutura do seu BD, não no PHP.
    $coluna_estoque = 'quantidade_estoque'; 
?>

<section id="variedades" class="products-section page-container">
    <div class="page-header">
        <h1>Nossos Produtos</h1>
        <p>Descubra a linha completa para uma pele radiante e saudável.</p>
    </div>

    <div class="search-container">
        <input type="text" id="search-bar" placeholder="Buscar por nome ou descrição..." onkeyup="filterProducts()">
    </div>
    
    <div id="no-results" style="display: none;"> 
        <p>Nenhum produto encontrado para sua busca. Tente um termo diferente.</p>
    </div>

  <div ="product-grid">
    <?php
    // 2. EXECUTAR A CONSULTA NO BANCO DE DADOS
    
    // QUERY CORRIGIDA: Usa a variável {$coluna_estoque} no SELECT. (Linha 54/55)
    $sql = "SELECT 
                id, 
                nome, 
                descricao, 
                preco, 
                url_imagem, 
                ativo,
                {$coluna_estoque} 
              FROM produtos
              WHERE ativo = 1"; 

    $resultado = FALSE; // Inicializando o resultado

    // Linha 57 (Aproximadamente) - Execução da Query
    if (isset($conn) && $conn) {
      $resultado = $conn->query($sql);
    } else {
      echo '<p style="color: red; grid-column: 1 / -1;">ERRO: A conexão com o banco de dados falhou (conexao.php).</p>';
    }

    // 3. VERIFICAR E ITERAR OS RESULTADOS
    if ($resultado === FALSE && isset($conn)) {
        // Exibe o erro SQL se a query falhar (útil para depuração)
        echo '<p style="color: red; grid-column: 1 / -1;">ERRO FATAL NA QUERY SQL: ' . htmlspecialchars($conn->error) . '</p>';
    }
    
    if ($resultado && $resultado->num_rows > 0) {
        // Loop para processar cada produto encontrado
        while($row = $resultado->fetch_assoc()) {
            
            // Leitura e sanitização dos dados
            $id_produto = $row["id"]; 
            $nome = htmlspecialchars($row["nome"]);
            $descricao = htmlspecialchars($row["descricao"]); 
            $preco = is_numeric($row["preco"]) ? $row["preco"] : 0; 
            $preco_formatado = number_format($preco, 2, ',', '.'); 
            
            // Usa o nome da imagem do banco de dados (url_imagem)
            $nome_imagem = htmlspecialchars($row["url_imagem"]);
            // Adiciona o prefixo 'images/'
            $imagem_src = 'images/' . $nome_imagem;
            
            // A coluna de estoque é lida usando a variável
            $estoque_atual = $row[$coluna_estoque];
            $texto_estoque = ($estoque_atual > 0) ? 'Estoque: ' . $estoque_atual : 'Esgotado';
            
            // 4. ESTRUTURA HTML DE CADA CARD
            echo '<div class="product-card" data-id="' . $id_produto . '">';
            echo '      <div class="product-image-container">';
            // Adiciona tratamento de erro para imagem e texto do estoque
            echo '          <img src="' . $imagem_src . '" alt="Imagem do produto ' . $nome . '" onerror="this.onerror=null;this.src=\'images/placeholder.png\';">'; 
           
            echo '      <h3>' . $nome . '</h3>';
            echo '      <p class="product-subtitle">' . $descricao . '</p>';
            echo '      <p class="product-price">R$ ' . $preco_formatado . '</p>';
            
            // O BOTÃO DO CARRINHO
            if ($estoque_atual > 0) {
                  echo ' <a href="carrinho.php?acao=add&id=' . $id_produto . '" class="btn btn-primary add-to-cart-button">Adicionar ao Carrinho</a>';
            } else {
                  echo ' <button class="btn btn-primary disabled-button" disabled>Adicionar ao carrinho</button>';
            }
            echo '</div>';
        }
    } else if ($resultado !== FALSE) {
        echo '<p class="info-message" style="grid-column: 1 / -1;">Não há produtos cadastrados ou ativos para exibição.</p>';
    }
    ?>
</div>
</section>

<?php
    include 'footer.php'; 

    // Código JavaScript para a funcionalidade de busca (DEIXADO COMO ESTAVA)
    echo '<script>';
    echo 'function filterProducts() {';
    echo '      var input, filter, cards, i, resultsFound = false;';
    echo '      input = document.getElementById("search-bar");';
    echo '      filter = input.value.toUpperCase();';
    echo '      cards = document.querySelector(".product-grid").getElementsByClassName("product-card");';
    
    echo '      for (i = 0; i < cards.length; i++) {';
    // Obtém o nome (H3)
    echo '          var nomeElement = cards[i].getElementsByTagName("h3")[0];';
    // Obtém a descrição (Elemento com classe product-subtitle)
    echo '          var descElement = cards[i].querySelector(".product-subtitle");'; 
    
    echo '          if (nomeElement) {';
    // Captura o texto do nome e da descrição
    echo '              var txtNome = nomeElement.textContent || nomeElement.innerText;';
    echo '              var txtDesc = descElement ? (descElement.textContent || descElement.innerText) : "";';
    // Combina o nome e a descrição para formar o texto completo de busca
    echo '              var txtValue = txtNome + " " + txtDesc;';
    
    // Verifica se o filtro está contido no texto combinado
    echo '              if (txtValue.toUpperCase().indexOf(filter) > -1) {';
    echo '                  cards[i].style.display = "";';
    echo '                  resultsFound = true;';
    echo '              } else {';
    echo '                  cards[i].style.display = "none";';
    // Fecha a div
    echo '              }';
    echo '          }     ';
    echo '      }';
    
    // Mostra/Oculta a mensagem de "Nenhum Produto"
    echo '      var noResults = document.getElementById("no-results");';
    echo '      noResults.style.display = resultsFound ? "none" : "block";';
    echo '}';
    echo '</script>';
    
    // 5. FECHAR A CONEXÃO COM O BANCO DE DADOS
    // Adicionando verificação para fechar a conexão apenas se ela existir
    if (isset($conn) && $conn) {
        $conn->close();
    }
?>