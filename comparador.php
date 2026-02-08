<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';

$pageTitle = "Comparador de Veículos";

// Simulação de IDs para comparar (em um sistema real viria da SESSION ou GET)
$id1 = isset($_GET['v1']) ? (int)$_GET['v1'] : 1;
$id2 = isset($_GET['v2']) ? (int)$_GET['v2'] : 2;

$stmt = $pdo->prepare("SELECT v.*, (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id LIMIT 1) as main_image FROM vehicles v WHERE v.id IN (?, ?)");
$stmt->execute([$id1, $id2]);
$veiculos = $stmt->fetchAll();

// Organizar para facilitar o acesso
$v1 = isset($veiculos[0]) ? $veiculos[0] : null;
$v2 = isset($veiculos[1]) ? $veiculos[1] : null;
?>

<?php include '../includes/header.php'; ?>

<main class="container" style="padding: 4rem 0;">
    <div style="text-align: center; margin-bottom: 4rem;">
        <h1>Comparador de Veículos</h1>
        <p style="color: #666;">Compare lado a lado as especificações e escolha o melhor para você.</p>
    </div>

    <div style="display: grid; grid-template-columns: 250px 1fr 1fr; gap: 2px; background: #eee; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
        <!-- Cabeçalho -->
        <div style="background: #f8f9fa; padding: 30px 20px;"></div>
        <div style="background: white; padding: 30px 20px; text-align: center;">
            <?php if($v1): ?>
                <img src="<?php echo $v1['main_image'] ?? 'https://via.placeholder.com/200x150'; ?>" style="width: 100%; max-width: 200px; border-radius: 8px; margin-bottom: 1rem;">
                <h3><?php echo $v1['model']; ?></h3>
                <p style="color: var(--accent-color); font-weight: 700;">R$ <?php echo number_format($v1['price'], 2, ',', '.'); ?></p>
            <?php else: ?>
                <div style="height: 150px; background: #f0f2f5; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 2px dashed #ddd; color: #999;">Selecionar Veículo 1</div>
            <?php endif; ?>
        </div>
        <div style="background: white; padding: 30px 20px; text-align: center;">
            <?php if($v2): ?>
                <img src="<?php echo $v2['main_image'] ?? 'https://via.placeholder.com/200x150'; ?>" style="width: 100%; max-width: 200px; border-radius: 8px; margin-bottom: 1rem;">
                <h3><?php echo $v2['model']; ?></h3>
                <p style="color: var(--accent-color); font-weight: 700;">R$ <?php echo number_format($v2['price'], 2, ',', '.'); ?></p>
            <?php else: ?>
                <div style="height: 150px; background: #f0f2f5; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 2px dashed #ddd; color: #999;">Selecionar Veículo 2</div>
            <?php endif; ?>
        </div>

        <!-- Linhas de Atributos -->
        <div style="background: #f8f9fa; padding: 15px 20px; font-weight: 600;">Marca</div>
        <div style="background: white; padding: 15px 20px; text-align: center;"><?php echo $v1 ? $v1['brand'] : '-'; ?></div>
        <div style="background: white; padding: 15px 20px; text-align: center;"><?php echo $v2 ? $v2['brand'] : '-'; ?></div>

        <div style="background: #f8f9fa; padding: 15px 20px; font-weight: 600;">Ano</div>
        <div style="background: white; padding: 15px 20px; text-align: center;"><?php echo $v1 ? $v1['year'] : '-'; ?></div>
        <div style="background: white; padding: 15px 20px; text-align: center;"><?php echo $v2 ? $v2['year'] : '-'; ?></div>

        <div style="background: #f8f9fa; padding: 15px 20px; font-weight: 600;">Cor</div>
        <div style="background: white; padding: 15px 20px; text-align: center;"><?php echo $v1 ? $v1['color'] : '-'; ?></div>
        <div style="background: white; padding: 15px 20px; text-align: center;"><?php echo $v2 ? $v2['color'] : '-'; ?></div>

        <div style="background: #f8f9fa; padding: 15px 20px; font-weight: 600;">Avaliação</div>
        <div style="background: white; padding: 15px 20px; text-align: center; color: #F59E0B;">
            <?php if($v1): ?>
                <i class="fas fa-star"></i> <?php echo $v1['rating']; ?>
            <?php else: ?> - <?php endif; ?>
        </div>
        <div style="background: white; padding: 15px 20px; text-align: center; color: #F59E0B;">
            <?php if($v2): ?>
                <i class="fas fa-star"></i> <?php echo $v2['rating']; ?>
            <?php else: ?> - <?php endif; ?>
        </div>

        <div style="background: #f8f9fa; padding: 15px 20px; font-weight: 600;">Visualizações</div>
        <div style="background: white; padding: 15px 20px; text-align: center;"><?php echo $v1 ? $v1['views_count'] : '-'; ?></div>
        <div style="background: white; padding: 15px 20px; text-align: center;"><?php echo $v2 ? $v2['views_count'] : '-'; ?></div>

        <!-- Ações -->
        <div style="background: #f8f9fa; padding: 30px 20px;"></div>
        <div style="background: white; padding: 30px 20px; text-align: center;">
            <?php if($v1): ?>
                <a href="detalhes.php?id=<?php echo $v1['id']; ?>" class="btn btn-primary" style="width: 100%;">Ver Anúncio</a>
            <?php endif; ?>
        </div>
        <div style="background: white; padding: 30px 20px; text-align: center;">
            <?php if($v2): ?>
                <a href="detalhes.php?id=<?php echo $v2['id']; ?>" class="btn btn-primary" style="width: 100%;">Ver Anúncio</a>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
