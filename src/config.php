<?php
// ============================================
// CONFIGURAÇÃO DE CONEXÃO — PostgreSQL (Docker)
// ============================================

define('DB_HOST', 'postgres');   // nome do container do PostgreSQL no docker-compose.yml
define('DB_PORT', '5432');
define('DB_USER', 'app_user');   // igual ao docker-compose.yml
define('DB_PASS', 'secret');     // igual ao docker-compose.yml
define('DB_NAME', 'app_db');

function getConexao(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "pgsql:host=" . DB_HOST
             . ";port=" . DB_PORT
             . ";dbname=" . DB_NAME;

        $opcoes = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
            $pdo->exec("SET client_encoding TO 'UTF8'");
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['erro' => 'Falha na conexão com o banco de dados.']);
            exit;
        }
    }

    return $pdo;
}