<?php
// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'crud_clientes');
define('DB_USER', 'crud_user');
define('DB_PASS', 'SuaSenhaAqui123');
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('<div style="font-family:monospace;padding:2rem;background:#fee;color:#c00;border:1px solid #c00;margin:2rem;border-radius:8px">
        <strong>Erro de conexão com o banco de dados:</strong><br>
        ' . htmlspecialchars($e->getMessage()) . '<br><br>
        Verifique as credenciais em <code>config.php</code>
    </div>');
}
