<?php
    $tituloPagina = "Sobre Nós"; 
    include 'header.php'; 
?>

<section id="sobre" class="about-section page-container">
    
    <div id="image-carousel" class="splide about-image-carousel" aria-label="Imagens da marca Skin Glow">
        <div class="splide__track">
            <ul class="splide__list">
                <li class="splide__slide">
                    <img src="images/toalha.png" alt="Toalhas">
                </li>
                <li class="splide__slide">
                    <img src="images/slide-9.png" alt="Produtos Skin Glow em um kit">
                </li>
                <li class="splide__slide">
                     <img src="images/banner.png" alt="Tônico Suavizante Skin Glow">
                </li>
            </ul>
        </div>
    </div>

    <div class="about-text">
        <h2>Nossa História</h2>
        <p>A Skin Glow nasceu de um desejo simples: criar uma rotina de skincare eficaz, com ingredientes de alta qualidade e que celebrasse a beleza natural de cada pele.</p>
        <p>Cada produto foi desenvolvido com carinho e dedicação, combinando tecnologia avançada para entregar muito mais do que beleza: hidratação profunda, frescor revigorante e luminosidade para todos os tipos de pele.</p>
    </div>
</section>

<section id="testimonials-carousel" class="testimonials-section splide" aria-label="Depoimentos de Clientes">
    <h2>O que nossas clientes dizem</h2>
    <div class="splide__track">
        <ul class="splide__list">
            <li class="splide__slide">
                <div class="testimonial-card">
                    <p>"Minha pele nunca esteve tão macia e iluminada. O sérum da Skin Glow é simplesmente mágico! Recomendo de olhos fechados."</p>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/150?img=1" alt="Foto da cliente Ana">
                        <h4>Ana Clara S.</h4>
                    </div>
                </div>
            </li>
            <li class="splide__slide">
                <div class="testimonial-card">
                    <p>"Estava com medo do óleo de limpeza deixar minha pele oleosa, mas ele tira toda a maquiagem e deixa um toque aveludado. Amei!"</p>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/150?img=25" alt="Foto da cliente Juliana">
                        <h4>Juliana M.</h4>
                    </div>
                </div>
            </li>
            <li class="splide__slide">
                <div class="testimonial-card">
                    <p>"Finalmente uma marca que entende a minha pele. Os produtos são suaves, eficazes e o cheirinho é maravilhoso. Já sou fã!"</p>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/150?img=32" alt="Foto da cliente Fernanda">
                        <h4>Fernanda L.</h4>
                    </div>
                </div>
            </li>
            <li class="splide__slide">
                <div class="testimonial-card">
                    <p>"O hidratante aqua gel é perfeito para o clima daqui. Leve, não pesa e a pele fica sequinha o dia todo. Virou meu favorito!"</p>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/150?img=45" alt="Foto da cliente Mariana">
                        <h4>Mariana P.</h4>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>

<?php
    include 'footer.php'; // Chama o rodapé (SÓ AQUI NO FINAL)
?>