<?php
session_start();
require_once 'conexao.php'; // Sua conexão com o banco de dados

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Coleta e sanitiza os dados do formulário
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha_limpa = $_POST['senha'] ?? '';
    
    // 2. Validações básicas
    if (empty($nome) || empty($email) || empty($senha_limpa)) {
        $erro = "Todos os campos são obrigatórios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Formato de e-mail inválido.";
    } elseif (strlen($senha_limpa) < 6) {
        $erro = "A senha deve ter no mínimo 6 caracteres.";
    } else {
        // 3. Criptografa a senha (ESSENCIAL!)
        $senha_hash = password_hash($senha_limpa, PASSWORD_DEFAULT);
        
        // 4. Verifica se o e-mail já existe
        $sql_check = "SELECT id_usuario FROM usuarios WHERE email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            // 5. Insere o novo usuário no banco de dados
            $sql_insert = "INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("sss", $nome, $email, $senha_hash);

            if ($stmt_insert->execute()) {
                // 6. SUCESSO: CRIA A SESSÃO DE LOGIN (AUTENTICAÇÃO AUTOMÁTICA)
                $_SESSION['id_usuario'] = $conn->insert_id; // Obtém o ID que acabou de ser inserido
                $_SESSION['nome_usuario'] = $nome; 
                
                // Redireciona para a página inicial ou de produtos
                header("Location: index.php"); 
                exit();
            } else {
                $erro = "Erro ao registrar. Tente novamente: " . $conn->error;
            }
        }
    }
}

// ... Código HTML do formulário de registro, exibindo $erro se houver ...
?>