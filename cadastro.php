<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Todos os campos são obrigatórios.";
    } elseif ($password !== $confirm_password) {
        $error = "As senhas não coincidem.";
    } elseif (strlen($password) < 6) {
        $error = "A senha deve ter pelo menos 6 caracteres.";
    } else {
        if (registerUser($name, $email, $password)) {
            $success = "Conta criada com sucesso! Você já pode entrar.";
        } else {
            $error = "Este e-mail já está cadastrado.";
        }
    }
}

$pageTitle = "Criar Conta";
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
<body class="page-transition" style="background: var(--primary-color); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem;">
    <div style="background: white; padding: 3rem; border-radius: 12px; width: 100%; max-width: 450px; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
        <div style="text-align: center; margin-bottom: 2rem;">
            <a href="../index.php" style="text-decoration: none; font-size: 2rem; font-weight: 700; color: var(--primary-color);">
                <span style="color: var(--accent-color);">Motor</span>Market
            </a>
            <h2 style="margin-top: 1rem;">Crie sua conta</h2>
            <p style="color: #666;">Junte-se à maior comunidade de veículos.</p>
        </div>

        <?php if($error): ?>
            <div style="background: #FEE2E2; color: #991B1B; padding: 10px; border-radius: 6px; margin-bottom: 1.5rem; font-size: 0.9rem; text-align: center;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div style="background: #D1FAE5; color: #065F46; padding: 10px; border-radius: 6px; margin-bottom: 1.5rem; font-size: 0.9rem; text-align: center;">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <br><a href="login.php" style="font-weight: 700; color: #065F46;">Clique aqui para entrar</a>
            </div>
        <?php endif; ?>

        <form action="cadastro.php" method="POST">
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.4rem; font-weight: 600;">Nome Completo</label>
                <input type="text" name="name" required placeholder="Seu Nome" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; outline: none;">
            </div>
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.4rem; font-weight: 600;">E-mail</label>
                <input type="email" name="email" required placeholder="seu@email.com" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; outline: none;">
            </div>
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.4rem; font-weight: 600;">Senha</label>
                <input type="password" name="password" required placeholder="Mínimo 6 caracteres" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; outline: none;">
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.4rem; font-weight: 600;">Confirmar Senha</label>
                <input type="password" name="confirm_password" required placeholder="Repita a senha" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; outline: none;">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 14px;">Criar Conta</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: #666;">
            Já tem uma conta? <a href="login.php" style="color: var(--accent-color); font-weight: 600; text-decoration: none;">Entrar</a>
        </p>
    </div>
</body>
</html>
