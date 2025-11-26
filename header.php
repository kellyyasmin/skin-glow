<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($tituloPagina) ? $tituloPagina : 'Skin Glow'; ?> - Skin Glow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo-link">
                <img src="images/logo.png" alt="Skin Glow Logo" class="logo-img">
            </a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="produtos.php">Produtos</a></li>
                <li><a href="sobre.php">Sobre</a></li>
            </ul>
            <div class="nav-icons">
                <a href="carrinho.php" class="cart-icon-link">
                    <img src="images/cart-icon.png" alt="Carrinho de Compras" class="cart-icon">
                    <span id="cart-badge" class="cart-badge hidden">0</span> 
                </a>
                <a href="login.php" class="btn-nav">Login</a>
            </div>
        </nav>
    </header>
    <main>