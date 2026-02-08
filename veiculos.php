<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';

$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$marca = isset($_GET['marca']) ? $_GET['marca'] : '';
$ano_min = isset($_GET['ano_min']) ? $_GET['ano_min'] : '';
$preco_max = isset($_GET['preco_max']) ? $_GET['preco_max'] : '';

$pageTitle = $tipo ? "Listagem de " . ucfirst($tipo) . "s" : "Todos os Veículos";

// Construção da Query de Filtro
$query = "SELECT v.*, (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id LIMIT 1) as main_image FROM vehicles v WHERE 1=1";
$params = [];

if ($tipo) {
    $query .= " AND v.type = ?";
    $params[] = $tipo;
}
if ($marca) {
    $query .= " AND v.brand LIKE ?";
    $params[] = "%$marca%";
}
if ($ano_min) {
    $query .= " AND v.year >= ?";
    $params[] = $ano_min;
}
if ($preco_max) {
    $query .= " AND v.price <= ?";
    $params[] = $preco_max;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$veiculos = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<section style="background: var(--primary-color); padding: 3rem 0; color: white;">
    <div class="container">
        <h1><?php echo $pageTitle; ?></h1>
        <p>Encontre o veículo ideal para você entre as melhores ofertas.</p>
    </div>
</section>

<main class="container" style="padding: 3rem 0;">
    <div style="display: grid; grid-template-columns: 280px 1fr; gap: 2rem;">
        <!-- Sidebar de Filtros -->
        <aside>
            <form action="veiculos.php" method="GET" style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
                
                <h3 style="margin-bottom: 1.5rem;">Filtros</h3>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Marca / Modelo</label>
                    <input type="text" name="marca" value="<?php echo $marca; ?>" placeholder="Ex: Toyota" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Ano Mínimo</label>
                    <select name="ano_min" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                        <option value="">Qualquer ano</option>
                        <?php for($i=2025; $i>=2000; $i--): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($ano_min == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Preço Máximo (R$)</label>
                    <input type="number" name="preco_max" value="<?php echo $preco_max; ?>" placeholder="Ex: 100000" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Filtrar Resultados</button>
                <a href="veiculos.php?tipo=<?php echo $tipo; ?>" style="display: block; text-align: center; margin-top: 1rem; color: #666; text-decoration: none; font-size: 0.9rem;">Limpar Filtros</a>
            </form>
        </aside>

        <!-- Grid de Resultados -->
        <section>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <p>Mostrando <strong><?php echo count($veiculos); ?></strong> veículos encontrados.</p>
                <select style="padding: 8px; border-radius: 6px; border: 1px solid #ddd;">
                    <option>Mais recentes</option>
                    <option>Menor preço</option>
                    <option>Maior preço</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
                <?php if(empty($veiculos)): ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 4rem; background: white; border-radius: 12px;">
                        <i class="fas fa-search" style="font-size: 3rem; color: #ddd; margin-bottom: 1rem;"></i>
                        <h3>Nenhum veículo encontrado</h3>
                        <p>Tente ajustar seus filtros para encontrar o que procura.</p>
                    </div>
                <?php endif; ?>

                <?php foreach($veiculos as $v): ?>
                    <div class="vehicle-card">
                        <?php if($v['badge'] != 'nenhum'): ?>
                            <span class="badge badge-<?php echo str_replace('_', '-', $v['badge']); ?>">
                                <?php echo str_replace('_', ' ', $v['badge']); ?>
                            </span>
                        <?php endif; ?>
                        
                        <img src="<?php echo $v['main_image'] ?? 'https://via.placeholder.com/400x300?text=Sem+Foto'; ?>" alt="<?php echo $v['model']; ?>">
                        
                        <div style="padding: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                                <div>
                                    <span style="font-size: 0.8rem; color: var(--accent-color); font-weight: 600; text-transform: uppercase;"><?php echo $v['brand']; ?></span>
                                    <h3 style="margin: 0;"><?php echo $v['model']; ?></h3>
                                </div>
                                <span class="status-tag status-<?php echo $v['status']; ?>"><?php echo ucfirst($v['status']); ?></span>
                            </div>

                            <div class="rating-stars">
                                <?php 
                                $stars = round($v['rating']);
                                for($i=1; $i<=5; $i++) echo $i <= $stars ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                ?>
                                <span style="color: #666; font-size: 0.8rem; margin-left: 5px;">(<?php echo $v['views_count']; ?> views)</span>
                            </div>

                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;"><?php echo $v['year']; ?> • <?php echo $v['color']; ?></p>
                            
                            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 1rem;">
                                <span style="font-size: 1.25rem; font-weight: 700; color: var(--primary-color);">R$ <?php echo number_format($v['price'], 2, ',', '.'); ?></span>
                                <a href="detalhes.php?id=<?php echo $v['id']; ?>" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.8rem;">Ver Detalhes</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
