<?php
/**
 * MotorMarket - Arquivo de Configuração
 * Projeto Educacional para TCC
 */

// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'motormarket');

// Iniciar Sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conexão com o Banco de Dados
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Em produção, ocultar detalhes do erro
    // die("Erro na conexão com o banco de dados.");
}

// Constantes do Sistema
define('SITE_NAME', 'MotorMarket');
define('BASE_URL', 'http://localhost/motormarket');

// Cores da Identidade Visual (para referência no PHP se necessário)
$theme = [
    'primary' => '#0A2540', // Azul escuro
    'secondary' => '#1F2933', // Cinza escuro
    'white' => '#FFFFFF',
    'accent' => '#3B82F6'  // Azul claro
];
?>
