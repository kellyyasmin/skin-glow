<?php
    $tituloPagina = "Desperte sua Pele Radiante"; 
    include 'header.php'; 
?>

<style>
    /* Forçando o layout da seção rosa */
    .benefits-section-custom {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 50px !important;
        max-width: 1100px !important;
        margin: 80px auto !important;
        
        /* O DEGRADÊ ROSA EXATO */
        background: linear-gradient(135deg, #fff5f5 0%, #fce2e2 100%) !important;
        
        /* Bordas e Sombras */
        border-radius: 30px !important;
        padding: 60px !important;
        box-shadow: 0 20px 40px rgba(240, 180, 180, 0.3) !important;
    }

    /* Texto */
    .benefits-content-custom {
        flex: 1 !important;
    }
    
    .benefits-content-custom h2 {
        font-family: 'Cormorant Garamond', serif !important;
        font-size: 3rem !important;
        color: #583e3e !important;
        margin-top: 0 !important;
        margin-bottom: 10px !important;
        text-align: left !important;
    }

    .benefits-content-custom p.subtitle {
        font-family: 'Poppins', sans-serif !important;
        font-size: 1.2rem !important;
        color: #e08c8c !important;
        margin-bottom: 30px !important;
        text-transform: uppercase !important;
        letter-spacing: 2px !important;
    }

    /* Lista com Checkmarks */
    .benefits-list-custom {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .benefits-list-custom li {
        font-size: 1.1rem !important;
        color: #583e3e !important;
        margin-bottom: 15px !important;
        display: flex !important;
        align-items: center !important;
        font-weight: 500 !important;
    }

    .benefits-list-custom li::before {
        content: '✓' !important;
        display: inline-block !important;
        margin-right: 15px !important;
        color: #583e3e !important;
        font-weight: bold !important;
        font-size: 1.3rem !important;
        background: rgba(255,255,255,0.5) !important;
        width: 30px !important;
        height: 30px !important;
        border-radius: 50% !important;
        text-align: center !important;
        line-height: 30px !important;
    }

    /* Imagem */
    .benefits-image-custom {
        flex: 1 !important;
        text-align: center !important;
    }

    .benefits-image-custom img {
        max-width: 100% !important;
        border-radius: 20px !important;
        transform: rotate(3deg) !important; /* O charmoso giro na imagem */
        box-shadow: 0 15px 30px rgba(88, 62, 62, 0.15) !important;
        border: 5px solid #fff !important;
    }

    /* Responsividade para Celular */
    @media (max-width: 768px) {
        .benefits-section-custom {
            flex-direction: column !important;
            text-align: center !important;
            padding: 30px !important;
        }
        .benefits-content-custom h2 {
            text-align: center !important;
        }
        .benefits-list-custom li {
            justify-content: center !important;
            text-align: left !important;
        }
    }
</style>


<section id="home" class="hero">
    <div class="hero-content">
        <h1>Produtos que melhoram sua pele</h1>
        <p>Pele macia,e mais hidratada!</p>
        <a href="produtos.php" class="btn">Conheça nossa linha</a>
    </div>
</section>

<section id="sobre-preview" class="about-section page-container">
    <div class="about-images">
       <img src="images/slide- 10.png" alt="Kit de Cuidados Skin Glow">
       <img src="images/acessorios.png" alt="Acessórios Skin Glow">
    </div>
    <div class="about-text">
        <h2>O essencial que sua pele merece!</h2>
        <p>Cada produto foi desenvolvido com carinho e dedicação, combinando ingredientes de alta qualidade e tecnologia avançada para entregar muito mais do que beleza: hidratação profunda, frescor revigorante e luminosidade natural.</p>
        <a href="sobre.php" class="btn">Nossa História</a>
    </div>
</section>

<section class="benefits-section-custom">
    <div class="benefits-content-custom">
        <h2>Esfoliante facial</h2>
        <p class="subtitle">Beleza que nasce aqui.</p>
        <ul class="benefits-list-custom">
            <li>Melhora a absorção de produtos</li>
            <li>Desobstrução dos poros</li>
            <li>Brilho natural e uniformidade</li>
            <li>Pele macia e renovada</li>
            <li>Estimula a renovação celular</li>
        </ul>
    </div>
    <div class="benefits-image-custom">
        <img src="images/esfoliante-facial.png" alt="Esfoliante Facial Skin Glow">
    </div>
</section>

<?php
    include 'footer.php'; 
?>