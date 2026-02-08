<?php 
require_once '../includes/config.php';
$pageTitle = "Chat com Vendedor";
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
<body class="page-transition" style="height: 100vh; display: flex; flex-direction: column;">
    <header style="background-color: var(--primary-color); color: var(--white); padding: 1rem 0;">
        <div class="container">
            <nav style="display: flex; justify-content: space-between; align-items: center;">
                <div class="logo">
                    <a href="../index.php" style="color: white; text-decoration: none; font-size: 1.5rem; font-weight: 700;">
                        <span style="color: var(--accent-color);">Motor</span>Market
                    </a>
                </div>
                <a href="javascript:history.back()" style="color: white; text-decoration: none;"><i class="fas fa-arrow-left"></i> Voltar</a>
            </nav>
        </div>
    </header>

    <main style="flex: 1; display: flex; justify-content: center; align-items: center; background: #f0f2f5; padding: 20px;">
        <div style="width: 100%; max-width: 900px; height: 80vh; background: white; border-radius: 12px; display: flex; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <!-- Lista de Conversas -->
            <aside style="width: 300px; border-right: 1px solid #eee; display: flex; flex-direction: column;">
                <div style="padding: 20px; border-bottom: 1px solid #eee;">
                    <h3>Mensagens</h3>
                </div>
                <div style="flex: 1; overflow-y: auto;">
                    <div style="padding: 15px; background: #EBF5FF; border-left: 4px solid var(--accent-color); cursor: pointer;">
                        <strong>Vendedor Toyota</strong>
                        <p style="font-size: 0.8rem; color: #666; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Olá! O carro ainda está disponível?</p>
                    </div>
                </div>
            </aside>

            <!-- Área do Chat -->
            <section style="flex: 1; display: flex; flex-direction: column;">
                <div style="padding: 15px 20px; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 10px;">
                    <div style="width: 40px; height: 40px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <strong>Vendedor Toyota</strong>
                        <p style="font-size: 0.75rem; color: #10B981;">Online</p>
                    </div>
                </div>

                <div style="flex: 1; padding: 20px; overflow-y: auto; background: #f9fafb; display: flex; flex-direction: column; gap: 15px;">
                    <div style="align-self: flex-start; background: white; padding: 10px 15px; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-width: 70%;">
                        Olá! Como posso ajudar você hoje com o Toyota Corolla?
                        <span style="display: block; font-size: 0.7rem; color: #999; margin-top: 5px;">10:30</span>
                    </div>
                    <div style="align-self: flex-end; background: var(--accent-color); color: white; padding: 10px 15px; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 70%;">
                        Olá! O carro ainda está disponível para visita?
                        <span style="display: block; font-size: 0.7rem; color: rgba(255,255,255,0.7); margin-top: 5px;">10:32</span>
                    </div>
                </div>

                <div style="padding: 20px; border-top: 1px solid #eee; display: flex; gap: 10px;">
                    <input type="text" placeholder="Digite sua mensagem..." style="flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 25px; outline: none;">
                    <button style="width: 45px; height: 45px; border-radius: 50%; border: none; background: var(--accent-color); color: white; cursor: pointer;">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
