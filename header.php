<?php 
require_once 'config.php'; 
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " | " . SITE_NAME : SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="page-transition">
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <a href="<?php echo BASE_URL; ?>/index.php" style="color: white; text-decoration: none; font-size: 1.5rem; font-weight: 700;">
                        <span style="color: var(--accent-color);">Motor</span>Market
                    </a>
                </div>
                <ul class="nav-links">
                    <li><a href="<?php echo BASE_URL; ?>/index.php">Início</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/pages/veiculos.php?tipo=carro">Carros</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/pages/veiculos.php?tipo=moto">Motos</a></li>
                    
                    <?php if(isLoggedIn()): ?>
                        <li class="dropdown">
                            <a href="#"><i class="fas fa-bell"></i></a>
                            <!-- Menu de notificações simulado -->
                        </li>
                        <li><a href="<?php echo BASE_URL; ?>/pages/favoritos.php"><i class="fas fa-heart"></i></a></li>
                        <li style="position: relative;" class="user-menu">
                            <a href="<?php echo BASE_URL; ?>/pages/perfil.php" class="btn btn-primary" style="padding: 8px 16px;">
                                <i class="fas fa-user-circle"></i> <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>
                            </a>
                            <div class="dropdown-content">
                                <?php if(isAdmin()): ?>
                                    <a href="<?php echo BASE_URL; ?>/admin/index.php"><i class="fas fa-lock"></i> Painel Admin</a>
                                <?php endif; ?>
                                <a href="<?php echo BASE_URL; ?>/pages/anunciar.php"><i class="fas fa-plus"></i> Anunciar</a>
                                <a href="<?php echo BASE_URL; ?>/pages/logout.php" style="color: #EF4444;"><i class="fas fa-sign-out-alt"></i> Sair</a>
                            </div>
                        </li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>/pages/login.php">Entrar</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/pages/cadastro.php" class="btn btn-primary" style="padding: 8px 16px;">Cadastrar</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
