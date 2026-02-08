<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$pageTitle = "Meus Favoritos";

// Buscar favoritos reais do banco
$stmt = $pdo->prepare("SELECT v.*, (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id LIMIT 1) as main_image FROM favorites f JOIN vehicles v ON f.vehicle_id = v.id WHERE f.user_id = ?");
$stmt->execute([$user_id]);
$favoritos = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<main class="container" style="padding: 4rem 0;">
    <div style="margin-bottom: 3rem;">
        <h1><i class="fas fa-heart" style="color: #EF4444;"></i> Meus Favoritos</h1>
        <p style="color: #666;">Os veículos que você salvou para ver mais tarde.</p>
    </div>

    <?php if(empty($favoritos)): ?>
        <div style="background: white; padding: 5rem; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
            <i class="far fa-heart" style="font-size: 4rem; color: #ddd; margin-bottom: 1.5rem;"></i>
            <h3>Sua lista está vazia</h3>
            <p style="color: #666; margin-bottom: 2rem;">Navegue pelos anúncios e clique no coração para salvar seus favoritos.</p>
            <a href="veiculos.php" class="btn btn-primary">Explorar Veículos</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
            <?php foreach($favoritos as $v): ?>
                <div class="vehicle-card">
                    <button onclick="removerFavorito(<?php echo $v['id']; ?>)" style="position: absolute; top: 15px; right: 15px; background: white; border: none; width: 40px; height: 40px; border-radius: 50%; color: #EF4444; cursor: pointer; z-index: 10; box-shadow: 0 2px 8px rgba(0,0,0,0.2);"><i class="fas fa-heart"></i></button>
                    
                    <img src="<?php echo $v['main_image'] ?? 'https://via.placeholder.com/400x300'; ?>" alt="<?php echo $v['model']; ?>">
                    
                    <div style="padding: 1.5rem;">
                        <span style="font-size: 0.8rem; color: var(--accent-color); font-weight: 600;"><?php echo $v['brand']; ?></span>
                        <h3 style="margin-bottom: 1rem;"><?php echo $v['model']; ?></h3>
                        <p style="font-size: 1.25rem; font-weight: 700; color: var(--primary-color); margin-bottom: 1.5rem;">R$ <?php echo number_format($v['price'], 2, ',', '.'); ?></p>
                        <a href="detalhes.php?id=<?php echo $v['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center;">Ver Detalhes</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script>
function removerFavorito(id) {
    if(confirm('Remover este veículo dos seus favoritos?')) {
        alert('Simulação: Veículo removido dos favoritos.');
        location.reload();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
