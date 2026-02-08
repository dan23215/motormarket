<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$pageTitle = "Meu Perfil";

// Buscar anúncios do usuário
$stmt = $pdo->prepare("SELECT v.*, (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id LIMIT 1) as main_image FROM vehicles v WHERE v.user_id = ? ORDER BY v.created_at DESC");
$stmt->execute([$user_id]);
$meus_anuncios = $stmt->fetchAll();

// Buscar notificações
$stmt_notif = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt_notif->execute([$user_id]);
$notificacoes = $stmt_notif->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<main class="container" style="padding: 4rem 0;">
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 3rem;">
        <!-- Perfil Sidebar -->
        <aside>
            <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; margin-bottom: 2rem;">
                <div style="width: 120px; height: 120px; background: var(--light-gray); border-radius: 50%; margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 4rem; color: var(--primary-color);">
                    <i class="fas fa-user"></i>
                </div>
                <h2><?php echo $_SESSION['user_name']; ?></h2>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 1.5rem;"><?php echo $_SESSION['user_role'] == 'admin' ? 'Administrador' : 'Membro MotorMarket'; ?></p>
                <a href="logout.php" class="btn" style="color: #EF4444; border: 1px solid #EF4444; width: 100%;">Sair da Conta</a>
            </div>

            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">Notificações</h3>
                <?php if(empty($notificacoes)): ?>
                    <p style="font-size: 0.85rem; color: #999;">Nenhuma notificação nova.</p>
                <?php else: ?>
                    <?php foreach($notificacoes as $n): ?>
                        <div style="padding: 10px 0; border-bottom: 1px solid #eee; font-size: 0.85rem;">
                            <strong style="display: block; color: var(--accent-color);"><?php echo $n['title']; ?></strong>
                            <p><?php echo $n['message']; ?></p>
                            <small style="color: #999;"><?php echo date('d/m H:i', strtotime($n['created_at'])); ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </aside>

        <!-- Área de Conteúdo -->
        <section>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Meus Anúncios</h1>
                <a href="anunciar.php" class="btn btn-primary"><i class="fas fa-plus"></i> Criar Novo Anúncio</a>
            </div>

            <?php if(empty($meus_anuncios)): ?>
                <div style="background: white; padding: 4rem; border-radius: 12px; text-align: center; border: 2px dashed #ddd;">
                    <i class="fas fa-car" style="font-size: 3rem; color: #ddd; margin-bottom: 1.5rem;"></i>
                    <h3>Você ainda não tem anúncios ativos</h3>
                    <p style="color: #666; margin-bottom: 2rem;">Venda seu carro ou moto rapidamente no MotorMarket.</p>
                    <a href="anunciar.php" class="btn btn-primary">Começar a Anunciar</a>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <?php foreach($meus_anuncios as $a): ?>
                        <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); display: flex; gap: 2rem; align-items: center;">
                            <img src="<?php echo $a['main_image'] ?? 'https://via.placeholder.com/200x150'; ?>" style="width: 180px; height: 120px; object-fit: cover; border-radius: 8px;">
                            
                            <div style="flex: 1;">
                                <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 0.5rem;">
                                    <span class="status-tag status-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span>
                                    <span style="font-size: 0.8rem; color: #999;"><?php echo $a['type'] == 'carro' ? '🚗 Carro' : '🏍️ Moto'; ?></span>
                                </div>
                                <h3 style="margin-bottom: 0.5rem;"><?php echo $a['brand'] . ' ' . $a['model']; ?></h3>
                                <p style="font-weight: 700; color: var(--accent-color); font-size: 1.2rem;">R$ <?php echo number_format($a['price'], 2, ',', '.'); ?></p>
                                <div style="display: flex; gap: 20px; font-size: 0.85rem; color: #666; margin-top: 0.5rem;">
                                    <span><i class="fas fa-eye"></i> <?php echo $a['views_count']; ?> visualizações</span>
                                    <span><i class="fas fa-calendar-alt"></i> Criado em <?php echo date('d/m/Y', strtotime($a['created_at'])); ?></span>
                                </div>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <a href="editar_anuncio.php?id=<?php echo $a['id']; ?>" class="btn" style="background: #F3F4F6; color: var(--primary-color); padding: 8px 16px; font-size: 0.9rem; text-align: center;"><i class="fas fa-edit"></i> Editar</a>
                                <button onclick="confirmarExclusao(<?php echo $a['id']; ?>)" class="btn" style="background: #FEE2E2; color: #EF4444; padding: 8px 16px; font-size: 0.9rem;"><i class="fas fa-trash"></i> Excluir</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div style="margin-top: 4rem;">
                <h2>Histórico de Simulações</h2>
                <div style="background: white; border-radius: 12px; overflow: hidden; margin-top: 1rem; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead style="background: var(--light-gray);">
                            <tr>
                                <th style="padding: 15px; text-align: left;">Veículo</th>
                                <th style="padding: 15px; text-align: left;">Valor Total</th>
                                <th style="padding: 15px; text-align: left;">Parcelas</th>
                                <th style="padding: 15px; text-align: left;">Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px;">Toyota Corolla</td>
                                <td style="padding: 15px;">R$ 120.000,00</td>
                                <td style="padding: 15px;">48x R$ 3.120,00</td>
                                <td style="padding: 15px; color: #999;">08/02/2026</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</main>

<script>
function confirmarExclusao(id) {
    if(confirm('Tem certeza que deseja excluir este anúncio? Esta ação não pode ser desfeita.')) {
        // Em um sistema real, redirecionaria para uma página de processamento
        alert('Simulação: Anúncio #' + id + ' excluído com sucesso.');
        location.reload();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
