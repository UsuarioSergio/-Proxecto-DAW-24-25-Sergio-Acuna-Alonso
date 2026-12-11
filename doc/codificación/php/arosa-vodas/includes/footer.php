<footer class="footer">
    <div class="container footer-content">
        <p>&copy; <?= date('Y') ?> Arosa Vodas. Proxecto Desenvolvemento de Aplicacións Web (DAW).</p>
        <div class="footer-links">
            <a href="index.php">Inicio</a>
            <a href="provedores.php">Catálogo</a>
            <?php if (isset($_SESSION['actor_id'])): ?>
                <?php if (($_SESSION['actor_rol'] ?? '') === 'cliente'): ?>
                    <a href="panel-provedor.php">O Meu Panel</a>
                <?php endif; ?>
                <a href="acciones/logout.php">Sair</a>
            <?php else: ?>
                <a href="login.php">Acceso</a>
                <a href="rexistro.php">Rexistro</a>
            <?php endif; ?>
            <a href="privacidade.php">Privacidade</a>
            <a href="cookies.php">Cookies</a>
            <a href="termos.php">Términos e Condicións</a>
        </div>
    </div>
</footer>