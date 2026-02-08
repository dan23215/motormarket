<?php 
require_once 'includes/config.php';
require_once 'includes/auth.php';

$pageTitle = "Home";

// Buscar veículos em destaque (limitado a 3)
$stmt = $pdo->query("SELECT v.*, (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id LIMIT 1) as main_image FROM vehicles v ORDER BY v.views_count DESC LIMIT 3");
$destaques = $stmt->fetchAll();

include 'includes/header.php'; 
?>

<!-- Hero Section / Carrossel -->
<section class="carousel-container">
    <div class="carousel-slide" id="hero-carousel">
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=1600" alt="Carro de luxo">
            <div class="carousel-caption">
                <h1>Encontre o carro dos seus sonhos</h1>
                <p>As melhores ofertas com as melhores condições do mercado.</p>
                <a href="pages/veiculos.php?tipo=carro" class="btn btn-primary">Ver Carros</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&q=80&w=1600" alt="Moto esportiva">
            <div class="carousel-caption">
                <h1>Sinta a liberdade em duas rodas</h1>
                <p>Motos de todas as categorias para o seu estilo de vida.</p>
                <a href="pages/veiculos.php?tipo=moto" class="btn btn-primary">Ver Motos</a>
            </div>
        </div>
    </div>
</section>

<!-- Barra de Pesquisa Rápida -->
<section style="margin-top: -50px; position: relative; z-index: 10;">
    <div class="container">
        <form action="pages/veiculos.php" method="GET" style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 1rem; align-items: end;">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.9rem;">Marca ou Modelo</label>
                <input type="text" name="marca" placeholder="Ex: Corolla" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.9rem;">Tipo</label>
                <select name="tipo" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                    <option value="">Todos</option>
                    <option value="carro">Carros</option>
                    <option value="moto">Motos</option>
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.9rem;">Preço Máximo</label>
                <input type="number" name="preco_max" placeholder="R$ 100.000" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;"><i class="fas fa-search"></i> Buscar</button>
        </form>
    </div>
</section>

<!-- Veículos em Destaque -->
<section style="padding: 6rem 0;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
            <div>
                <h2 style="font-size: 2rem;">Veículos em Destaque</h2>
                <p style="color: #666;">Os modelos mais buscados desta semana.</p>
            </div>
            <a href="pages/veiculos.php" style="color: var(--accent-color); text-decoration: none; font-weight: 600;">Ver todos <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2.5rem;">
            <?php foreach($destaques as $v): ?>
                <div class="vehicle-card">
                    <?php if($v['badge'] != 'nenhum'): ?>
                        <span class="badge badge-<?php echo str_replace('_', '-', $v['badge']); ?>">
                            <?php echo str_replace('_', ' ', $v['badge']); ?>
                        </span>
                    <?php endif; ?>
                    
                    <img src="<?php echo $v['main_image'] ?? 'https://via.placeholder.com/400x300'; ?>" alt="<?php echo $v['model']; ?>">
                    
                    <div style="padding: 2rem;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                            <div>
                                <span style="font-size: 0.8rem; color: var(--accent-color); font-weight: 600; text-transform: uppercase;"><?php echo $v['brand']; ?></span>
                                <h3 style="margin: 0; font-size: 1.4rem;"><?php echo $v['model']; ?></h3>
                            </div>
                            <span class="status-tag status-<?php echo $v['status']; ?>"><?php echo ucfirst($v['status']); ?></span>
                        </div>

                        <div class="rating-stars">
                            <?php 
                            $stars = round($v['rating']);
                            for($i=1; $i<=5; $i++) echo $i <= $stars ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                            ?>
                        </div>

                        <p style="color: #666; margin-bottom: 1.5rem;"><?php echo $v['year']; ?> • <?php echo $v['color']; ?></p>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 1.5rem;">
                            <span style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color);">R$ <?php echo number_format($v['price'], 2, ',', '.'); ?></span>
                            <a href="pages/detalhes.php?id=<?php echo $v['id']; ?>" class="btn btn-primary">Detalhes</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
