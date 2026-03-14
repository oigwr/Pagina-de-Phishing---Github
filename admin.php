<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT * FROM usuarios ORDER BY data_captura DESC");
    $registros = $stmt->fetchAll();
} catch(PDOException $e) {
    die("Erro: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin - Capturas</title>
    <style>
        body { font-family: Arial; background: #0d1117; color: #fff; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: #161b22; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #30363d; text-align: left; }
        th { background: #21262d; }
        h1 { color: #2ea043; }
    </style>
</head>
<body>
    <h1>🔒 Dados Capturados</h1>
    <p>Total: <?php echo count($registros); ?> registros</p>

    <?php if(count($registros) > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Usuário</th>
            <th>Senha</th>
            <th>IP</th>
            <th>Data</th>
        </tr>
        <?php foreach($registros as $reg): ?>
        <tr>
            <td><?php echo htmlspecialchars($reg['id']); ?></td>
            <td><?php echo htmlspecialchars($reg['usuario']); ?></td>
            <td><?php echo htmlspecialchars($reg['senha']); ?></td>
            <td><?php echo htmlspecialchars($reg['ip_address']); ?></td>
            <td><?php echo htmlspecialchars($reg['data_captura']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
    <p>Nenhum registro ainda.</p>
    <?php endif; ?>
</body>
</html>
