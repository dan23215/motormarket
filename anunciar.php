<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

$pageTitle = "Anunciar Veículo";
?>

<?php include '../includes/header.php'; ?>

<main class="container" style="padding: 4rem 0; max-width: 850px;">
    <div style="background: white; padding: 3rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h1>O que você vai anunciar?</h1>
            <p style="color: #666;">Preencha os detalhes abaixo para publicar seu veículo.</p>
        </div>
        
        <form onsubmit="alert('Simulação: Anúncio criado e enviado para aprovação!'); window.location.href='perfil.php'; return false;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Tipo de Veículo</label>
                    <div style="display: flex; gap: 1rem;">
                        <label style="flex: 1; border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center; cursor: pointer;">
                            <input type="radio" name="type" value="carro" checked style="margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto;">
                            <i class="fas fa-car" style="font-size: 1.5rem; display: block; margin-bottom: 5px;"></i> Carro
                        </label>
                        <label style="flex: 1; border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center; cursor: pointer;">
                            <input type="radio" name="type" value="moto" style="margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto;">
                            <i class="fas fa-motorcycle" style="font-size: 1.5rem; display: block; margin-bottom: 5px;"></i> Moto
                        </label>
                    </div>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Marca</label>
                    <input type="text" required placeholder="Ex: Honda" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Modelo</label>
                    <input type="text" required placeholder="Ex: Civic" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Ano</label>
                    <input type="number" required placeholder="2024" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Preço (R$)</label>
                    <input type="number" required placeholder="Ex: 85000" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Cor</label>
                    <input type="text" required placeholder="Ex: Branco Pérola" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Descrição Completa</label>
                <textarea rows="5" required placeholder="Descreva os opcionais, revisões e estado do veículo..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;"></textarea>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Imagens do Veículo (Upload Múltiplo)</label>
                <div style="border: 2px dashed #ddd; padding: 2rem; border-radius: 8px; text-align: center; background: #f9fafb; cursor: pointer;">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 2.5rem; color: #ccc; margin-bottom: 1rem;"></i>
                    <p>Clique ou arraste as fotos aqui</p>
                    <small style="color: #999;">Máximo de 10 fotos (JPG, PNG)</small>
                    <input type="file" multiple style="display: none;" id="file-upload">
                </div>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="button" onclick="history.back()" class="btn" style="flex: 1; background: #eee;">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="flex: 2; padding: 15px; font-size: 1.1rem;">Publicar Anúncio</button>
            </div>
        </form>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
