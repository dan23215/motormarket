<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Buscar detalhes do veículo e imagens
$stmt = $pdo->prepare("SELECT v.*, u.name as seller_name FROM vehicles v JOIN users u ON v.user_id = u.id WHERE v.id = ?");
$stmt->execute([$id]);
$v = $stmt->fetch();

if (!$v) {
    header("Location: veiculos.php");
    exit;
}

// Incrementar visualizações
$pdo->prepare("UPDATE vehicles SET views_count = views_count + 1 WHERE id = ?")->execute([$id]);

$stmt_img = $pdo->prepare("SELECT * FROM vehicle_images WHERE vehicle_id = ?");
$stmt_img->execute([$id]);
$images = $stmt_img->fetchAll();

// Se não houver imagens no banco, usar placeholders
if (empty($images)) {
    $images = [['image_path' => 'https://via.placeholder.com/800x600?text=Foto+1'], ['image_path' => 'https://via.placeholder.com/800x600?text=Foto+2']];
}

$pageTitle = $v['brand'] . " " . $v['model'];
?>

<?php include '../includes/header.php'; ?>

<main class="container" style="padding: 3rem 0;">
    <!-- Breadcrumb -->
    <nav style="margin-bottom: 2rem; font-size: 0.9rem; color: #666;">
        <a href="../index.php" style="color: var(--accent-color); text-decoration: none;">Início</a> / 
        <a href="veiculos.php?tipo=<?php echo $v['type']; ?>" style="color: var(--accent-color); text-decoration: none;"><?php echo ucfirst($v['type']); ?>s</a> / 
        <?php echo $v['model']; ?>
    </nav>

    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 3rem;">
        <!-- Coluna Esquerda: Imagens e Descrição -->
        <section>
            <!-- Carrossel de Imagens -->
            <div style="position: relative; background: black; border-radius: 12px; overflow: hidden; height: 500px;">
                <div class="carousel-slide" id="vehicle-carousel" style="height: 100%;">
                    <?php foreach($images as $img): ?>
                        <div class="carousel-item" style="height: 100%;">
                            <img src="<?php echo $img['image_path']; ?>" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button onclick="prevSlide()" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; border: none; padding: 15px; border-radius: 50%; cursor: pointer;"><i class="fas fa-chevron-left"></i></button>
                <button onclick="nextSlide()" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; border: none; padding: 15px; border-radius: 50%; cursor: pointer;"><i class="fas fa-chevron-right"></i></button>
            </div>

            <div style="margin-top: 2rem; background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h2>Descrição do Veículo</h2>
                    <div class="rating-stars" style="font-size: 1.2rem;">
                        <?php 
                        $stars = round($v['rating']);
                        for($i=1; $i<=5; $i++) echo $i <= $stars ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                        ?>
                        <span style="color: #666; font-size: 0.9rem; margin-left: 10px;"><?php echo $v['rating']; ?> / 5.0</span>
                    </div>
                </div>
                <p style="line-height: 1.8; color: #444;"><?php echo nl2br($v['description']); ?></p>

                <h3 style="margin-top: 2.5rem; margin-bottom: 1rem;">Ficha Técnica</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div style="padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between;">
                        <span style="color: #999;">Marca</span>
                        <strong><?php echo $v['brand']; ?></strong>
                    </div>
                    <div style="padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between;">
                        <span style="color: #999;">Modelo</span>
                        <strong><?php echo $v['model']; ?></strong>
                    </div>
                    <div style="padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between;">
                        <span style="color: #999;">Ano</span>
                        <strong><?php echo $v['year']; ?></strong>
                    </div>
                    <div style="padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between;">
                        <span style="color: #999;">Cor</span>
                        <strong><?php echo $v['color']; ?></strong>
                    </div>
                </div>
            </div>
        </section>

        <!-- Coluna Direita: Preço e Contato -->
        <aside>
            <div style="background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); position: sticky; top: 100px;">
                <div style="margin-bottom: 1.5rem;">
                    <span class="status-tag status-<?php echo $v['status']; ?>" style="font-size: 0.9rem; padding: 5px 15px;"><?php echo ucfirst($v['status']); ?></span>
                </div>
                
                <h1 style="font-size: 2rem; margin-bottom: 0.5rem;"><?php echo $v['brand'] . ' ' . $v['model']; ?></h1>
                <p style="font-size: 2.5rem; font-weight: 700; color: var(--primary-color); margin-bottom: 2rem;">R$ <?php echo number_format($v['price'], 2, ',', '.'); ?></p>

                <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                    <button class="btn" style="flex: 1; border: 1px solid #ddd; background: white;"><i class="far fa-heart"></i> Favoritar</button>
                    <a href="comparador.php?add=<?php echo $v['id']; ?>" class="btn" style="flex: 1; border: 1px solid #ddd; background: white;"><i class="fas fa-exchange-alt"></i> Comparar</a>
                </div>

                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                    <p style="font-size: 0.9rem; color: #666; margin-bottom: 1rem;">Vendedor</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <strong style="display: block;"><?php echo $v['seller_name']; ?></strong>
                            <span style="font-size: 0.8rem; color: #10B981;"><i class="fas fa-check-circle"></i> Vendedor Verificado</span>
                        </div>
                    </div>
                </div>

                <a href="chat.php?seller=<?php echo $v['user_id']; ?>&vehicle=<?php echo $v['id']; ?>" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem; text-align: center; margin-bottom: 1rem;"><i class="fas fa-comments"></i> Enviar Mensagem</a>
                <a href="simulacao.php?id=<?php echo $v['id']; ?>" class="btn" style="width: 100%; padding: 15px; font-size: 1.1rem; text-align: center; border: 2px solid var(--accent-color); color: var(--accent-color);"><i class="fas fa-calculator"></i> Simular Financiamento</a>
            </div>
        </aside>
    </div>
</main>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('#vehicle-carousel .carousel-item');
const totalSlides = slides.length;

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateCarousel();
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    updateCarousel();
}

function updateCarousel() {
    document.getElementById('vehicle-carousel').style.transform = `translateX(-${currentSlide * 100}%)`;
}
</script>

<?php include '../includes/footer.php'; ?>
