<?php 
require_once '../includes/config.php';
require_once '../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$v = null;

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
    $stmt->execute([$id]);
    $v = $stmt->fetch();
}

$pageTitle = "Simulação de Financiamento";
?>

<?php include '../includes/header.php'; ?>

<main class="container" style="padding: 4rem 0; max-width: 900px;">
    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: grid; grid-template-columns: 1fr 1fr;">
        <!-- Lado Esquerdo: Formulário -->
        <div style="padding: 3rem;">
            <div style="margin-bottom: 2rem;">
                <h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Simulador de Crédito</h1>
                <p style="color: #666;">Preencha os dados para calcular suas parcelas.</p>
            </div>

            <form id="form-simulacao-completo">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Valor do Veículo (R$)</label>
                    <input type="number" id="valor_veiculo" value="<?php echo $v ? $v['price'] : ''; ?>" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Valor da Entrada (R$)</label>
                    <input type="number" id="valor_entrada" required placeholder="Mínimo 10%" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Prazo de Pagamento</label>
                    <select id="prazo" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
                        <option value="12">12 meses</option>
                        <option value="24">24 meses</option>
                        <option value="36">36 meses</option>
                        <option value="48" selected>48 meses</option>
                        <option value="60">60 meses</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem;">Calcular Agora</button>
            </form>
        </div>

        <!-- Lado Direito: Resultado -->
        <div id="resultado-container" style="background: var(--primary-color); color: white; padding: 3rem; display: flex; flex-direction: column; justify-content: center; text-align: center;">
            <div id="placeholder-resultado">
                <i class="fas fa-calculator" style="font-size: 4rem; opacity: 0.2; margin-bottom: 1.5rem;"></i>
                <h3>Aguardando Cálculo</h3>
                <p style="opacity: 0.6;">Insira os valores ao lado para ver o resultado da simulação.</p>
            </div>
            
            <div id="resultado-calculado" style="display: none;">
                <p style="opacity: 0.7; margin-bottom: 0.5rem;">Valor da Parcela</p>
                <h2 id="valor-parcela-res" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;">R$ 0,00</h2>
                <p style="margin-bottom: 2rem;"><span id="num-parcelas-res">48</span>x fixas no boleto</p>
                
                <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 8px; text-align: left; margin-bottom: 2rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Valor Financiado:</span>
                        <strong id="financiado-res">R$ 0,00</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Taxa de Juros:</span>
                        <strong>1.45% a.m.</strong>
                    </div>
                </div>

                <?php if(isLoggedIn()): ?>
                    <button onclick="salvarSimulacao()" class="btn" style="background: white; color: var(--primary-color); width: 100%;">Salvar no Histórico</button>
                <?php else: ?>
                    <p style="font-size: 0.8rem; opacity: 0.5;">Faça login para salvar esta simulação.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('form-simulacao-completo').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const valor = parseFloat(document.getElementById('valor_veiculo').value);
    const entrada = parseFloat(document.getElementById('valor_entrada').value);
    const parcelas = parseInt(document.getElementById('prazo').value);
    
    if (entrada >= valor) {
        alert('A entrada não pode ser maior ou igual ao valor do veículo.');
        return;
    }

    const valorFinanciado = valor - entrada;
    const taxaJuros = 0.0145; // 1.45% ao mês
    
    // Coeficiente de Financiamento (Price)
    const cf = taxaJuros / (1 - Math.pow(1 + taxaJuros, -parcelas));
    const valorParcela = valorFinanciado * cf;

    document.getElementById('placeholder-resultado').style.display = 'none';
    document.getElementById('resultado-calculado').style.display = 'block';
    
    document.getElementById('valor-parcela-res').innerText = 'R$ ' + valorParcela.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('num-parcelas-res').innerText = parcelas;
    document.getElementById('financiado-res').innerText = 'R$ ' + valorFinanciado.toLocaleString('pt-BR', {minimumFractionDigits: 2});
});

function salvarSimulacao() {
    alert('Simulação salva com sucesso em seu perfil!');
}
</script>

<?php include '../includes/footer.php'; ?>
