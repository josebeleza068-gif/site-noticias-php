<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$base_dados = "ficheiros do crime";

$conexao = new mysqli($host, $usuario, $senha, $base_dados);

if ($conexao->connect_errno) {
    die("Erro de ligação à base de dados: " . $conexao->connect_error);
}

function registarUtilizador($conexao, $nomeCompleto, $username, $email, $senha, $confirmarSenha) {
    $nomeCompleto = htmlspecialchars(trim($nomeCompleto));
    $username = htmlspecialchars(trim($username));
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Email inválido.";
    }

    if (strlen($username) < 2 || strlen($username) > 50) {
        return "O nome de utilizador deve ter entre 2 e 50 caracteres.";
    }

    if (strlen($senha) < 6) {
        return "A palavra-passe deve ter pelo menos 6 caracteres.";
    }

    if ($senha !== $confirmarSenha) {
        return "As palavras-passe não coincidem.";
    }

    $verificar = $conexao->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $verificar->bind_param("ss", $email, $username);
    $verificar->execute();
    $verificar->store_result();

    if ($verificar->num_rows > 0) {
        return "Este email ou nome de utilizador já está registado.";
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $conexao->prepare("INSERT INTO users (nome_completo, username, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nomeCompleto, $username, $email, $senhaHash);

    if ($stmt->execute()) {
        return "Utilizador registado com sucesso.";
    } else {
        return "Erro ao registar utilizador: " . $stmt->error;
    }
}

function autenticarUtilizador($conexao, $identificador, $senha) {
    $identificador = htmlspecialchars(trim($identificador));

    $stmt = $conexao->prepare("SELECT id, username, password FROM users WHERE email = ? OR username = ?");
    $stmt->bind_param("ss", $identificador, $identificador);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($senha, $row['password'])) {
            session_start();
            $_SESSION['utilizador_autenticado'] = true;
            $_SESSION['utilizador_id'] = $row['id'];
            $_SESSION['utilizador_nome'] = $row['username'];
            return true;
        }
    }

    return false;
}
?>
