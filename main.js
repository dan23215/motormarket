/**
 * MotorMarket - JavaScript Principal
 * Funcionalidades: Carrossel Animado, Transições e Interações
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Carrossel da Hero Section
    const carousel = document.getElementById('hero-carousel');
    if (carousel) {
        let currentSlide = 0;
        const slides = carousel.querySelectorAll('.carousel-item');
        const totalSlides = slides.length;

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateCarousel();
        }

        function updateCarousel() {
            carousel.style.transform = `translateX(-${currentSlide * 100}%)`;
        }

        // Troca automática a cada 5 segundos
        setInterval(nextSlide, 5000);
    }

    // 2. Animação de entrada suave para elementos com scroll
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.vehicle-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease-out';
        observer.observe(card);
    });

    // 3. Simulação de Financiamento (Lógica Simples)
    const formSimulacao = document.getElementById('form-simulacao');
    if (formSimulacao) {
        formSimulacao.addEventListener('submit', (e) => {
            e.preventDefault();
            const valor = parseFloat(document.getElementById('valor_veiculo').value);
            const entrada = parseFloat(document.getElementById('valor_entrada').value);
            const parcelas = parseInt(document.getElementById('num_parcelas').value);
            
            const valorFinanciado = valor - entrada;
            const taxaJuros = 0.015; // 1.5% ao mês simulado
            
            // Fórmula de Juros Compostos Simples para Simulação
            const valorParcela = (valorFinanciado * taxaJuros) / (1 - Math.pow(1 + taxaJuros, -parcelas));
            
            const resultadoDiv = document.getElementById('resultado-simulacao');
            resultadoDiv.innerHTML = `
                <div style="background: #EBF5FF; padding: 1.5rem; border-radius: 8px; margin-top: 1rem; border-left: 4px solid #3B82F6;">
                    <h4 style="color: #1E40AF; margin-bottom: 0.5rem;">Resultado da Simulação</h4>
                    <p>Valor Financiado: <strong>R$ ${valorFinanciado.toLocaleString('pt-BR', {minimumFractionDigits: 2})}</strong></p>
                    <p>Parcelas: <strong>${parcelas}x de R$ ${valorParcela.toLocaleString('pt-BR', {minimumFractionDigits: 2})}</strong></p>
                    <p style="font-size: 0.8rem; margin-top: 0.5rem; color: #666;">*Taxa de juros estimada em 1.5% a.m. Sujeito a análise de crédito.</p>
                </div>
            `;
        });
    }
});
