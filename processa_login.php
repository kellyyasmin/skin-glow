<?php
// processa_login.php
session_start();
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['login-email'] ?? '');
    $senha_digitada = $_POST['login-password'] ?? '';
    
    // 1. Busca o usuário pelo e-mail
    $sql_login = "SELECT id_usuario, nome, senha_hash FROM usuarios WHERE email = ?";
    $stmt_login = $conn->prepare($sql_login);
    $stmt_login->bind_param("s", $email);
    $stmt_login->execute();
    $result_login = $stmt_login->get_result();

    if ($result_login->num_rows === 1) {
        $usuario = $result_login->fetch_assoc();
        
        // 2. Verifica a senha
        if (password_verify($senha_digitada, $usuario['senha_hash'])) {
            // SUCESSO! CRIA A SESSÃO
            $_SESSION['id_usuario'] = $usuario['id_usuario']; 
            $_SESSION['nome_usuario'] = $usuario['nome'];
            
            header("Location: index.php"); // Redireciona para a home
            exit();

        } else {
            // Senha incorreta
            header("Location: login.php?erro=senha"); 
            exit();
        }
    } else {
        // Usuário não encontrado
        header("Location: login.php?erro=email");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}

$conn->close();
?>