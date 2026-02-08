<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (isLoggedIn()) {
    header("Location: ../index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (loginUser($email, $password)) {
        header("Location: ../index.php");
        exit;
    } else {
        $error = "E-mail ou senha incorretos.";
    }
}

$pageTitle = "Entrar";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | MotorMarket</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="page-transition" style="background: var(--primary-color); height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="background: white; padding: 3rem; border-radius: 12px; width: 100%; max-width: 400px; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
        <div style="text-align: center; margin-bottom: 2rem;">
            <a href="../index.php" style="text-decoration: none; font-size: 2rem; font-weight: 700; color: var(--primary-color);">
                <span style="color: var(--accent-color);">Motor</span>Market
            </a>
            <p style="color: #666; margin-top: 0.5rem;">Acesse sua conta para continuar</p>
        </div>

        <?php if($error): ?>
            <div style="background: #FEE2E2; color: #991B1B; padding: 10px; border-radius: 6px; margin-bottom: 1.5rem; font-size: 0.9rem; text-align: center;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">E-mail</label>
                <div style="position: relative;">
                    <i class="fas fa-envelope" style="position: absolute; left: 12px; top: 14px; color: #999;"></i>
                    <input type="email" name="email" required placeholder="seu@email.com" style="width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #ddd; border-radius: 6px; outline: none;">
                </div>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Senha</label>
                <div style="position: relative;">
                    <i class="fas fa-lock" style="position: absolute; left: 12px; top: 14px; color: #999;"></i>
                    <input type="password" name="password" required placeholder="••••••••" style="width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #ddd; border-radius: 6px; outline: none;">
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; font-size: 0.85rem;">
                <label><input type="checkbox"> Lembrar-me</label>
                <a href="#" style="color: var(--accent-color); text-decoration: none;">Esqueceu a senha?</a>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 14px;">Entrar</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: #666;">
            Não tem uma conta? <a href="cadastro.php" style="color: var(--accent-color); font-weight: 600; text-decoration: none;">Cadastre-se</a>
        </p>
    </div>
</body>
</html>
