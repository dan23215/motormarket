    </main>
    <footer style="background-color: var(--primary-color); color: var(--white); padding: 3rem 0; margin-top: 4rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                <div>
                    <h3 style="margin-bottom: 1rem; color: var(--accent-color);">MotorMarket</h3>
                    <p style="font-size: 0.9rem; opacity: 0.8;">O melhor lugar para encontrar seu próximo veículo. Projeto educacional para TCC.</p>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem;">Links Rápidos</h4>
                    <ul style="list-style: none; font-size: 0.9rem;">
                        <li style="margin-bottom: 0.5rem;"><a href="pages/veiculos.php?tipo=carro" style="color: white; text-decoration: none;">Carros</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="pages/veiculos.php?tipo=moto" style="color: white; text-decoration: none;">Motos</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="pages/simulacao.php" style="color: white; text-decoration: none;">Simular Financiamento</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem;">Suporte</h4>
                    <ul style="list-style: none; font-size: 0.9rem;">
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: white; text-decoration: none;">FAQ</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: white; text-decoration: none;">Contato</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="admin/login.php" style="color: white; text-decoration: none;">Área Administrativa</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem;">Redes Sociais</h4>
                    <div style="display: flex; gap: 1rem;">
                        <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 2rem; padding-top: 2rem; text-align: center; font-size: 0.8rem; opacity: 0.6;">
                <p>&copy; <?php echo date('Y'); ?> MotorMarket - Sistema de Simulação para TCC. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
    <script src="assets/js/main.js"></script>
</body>
</html>
