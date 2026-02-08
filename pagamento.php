<?php 
require_once '../includes/config.php';
$pageTitle = "Pagamento Simulado";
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
<body class="page-transition">
    <header style="background-color: var(--primary-color); color: var(--white); padding: 1rem 0;">
        <div class="container">
            <nav style="display: flex; justify-content: space-between; align-items: center;">
                <div class="logo">
                    <a href="../index.php" style="color: white; text-decoration: none; font-size: 1.5rem; font-weight: 700;">
                        <span style="color: var(--accent-color);">Motor</span>Market
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main class="container" style="padding: 4rem 0; max-width: 600px;">
        <div style="background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <div style="text-align: center; margin-bottom: 2rem;">
                <i class="fas fa-shield-alt" style="font-size: 3rem; color: #10B981; margin-bottom: 1rem;"></i>
                <h1>Pagamento Simulado</h1>
                <p style="color: #666;">Este é um ambiente de simulação para o TCC.</p>
            </div>

            <div style="background: #FEF3C7; border-left: 4px solid #F59E0B; padding: 1rem; margin-bottom: 2rem; font-size: 0.9rem;">
                <strong>Aviso:</strong> Nenhuma transação real será realizada. Não insira dados de cartões reais.
            </div>

            <form onsubmit="alert('Simulação de compra realizada com sucesso!'); window.location.href='../index.php'; return false;">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Nome no Cartão</label>
                    <input type="text" required placeholder="NOME DO ESTUDANTE" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Número do Cartão (Simulado)</label>
                    <input type="text" required placeholder="0000 0000 0000 0000" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Validade</label>
                        <input type="text" required placeholder="MM/AA" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">CVV</label>
                        <input type="text" required placeholder="000" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; background-color: #10B981;">Finalizar Compra Simulada</button>
            </form>
        </div>
    </main>

    <footer style="background-color: var(--primary-color); color: var(--white); padding: 2rem 0; margin-top: 4rem; text-align: center;">
        <p>&copy; 2026 MotorMarket - Projeto TCC</p>
    </footer>
</body>
</html>
