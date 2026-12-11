<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Cookies - Arosa Vodas</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">💍 Arosa Vodas</a>
            <nav class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="provedores.php">Provedores</a>
                <?php if (isset($_SESSION['actor_id'])): ?>
                    <a href="acciones/logout.php" class="btn-logout">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="btn-secondary">Iniciar Sesión</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container" style="margin:40px auto;">
        <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:32px; box-shadow:var(--shadow);">
            <h1 style="margin-bottom:16px;">Política de Cookies</h1>
            <p style="color:var(--text-muted); margin-bottom:20px;">Última actualización: 2026 · Proxecto DAW Arosa Vodas</p>

            <h3 style="margin:20px 0 8px;">1. Que é unha cookie?</h3>
            <p style="margin-bottom:14px;">É un pequeno ficheiro que o navegador almacena para recordar información técnica necesaria para o funcionamento da aplicación web.</p>

            <h3 style="margin:20px 0 8px;">2. Cookies técnicas empregadas</h3>
            <p style="margin-bottom:14px;">Arosa Vodas emprega cookies técnicas de sesión (como a sesión PHP) imprescindibles para identificar ao usuario autenticado, manter o seu rol (parella ou provedor) e protexer o acceso ao panel de provedor.</p>

            <h3 style="margin:20px 0 8px;">3. Xestión desde o navegador</h3>
            <p>Podes eliminar ou bloquear as cookies en calquera momento desde a configuración do teu navegador, aínda que isto pechará a sesión activa.</p>
        </div>
    </main>

    <footer class="footer">
        <div class="container footer-content">
            <p>&copy; 2026 Arosa Vodas. Proxecto Desenvolvemento de Aplicacións Web (DAW).</p>
            <div class="footer-links">
                <a href="index.php">Inicio</a>
                <a href="privacidade.php">Política de Privacidade</a>
                <a href="termos.php">Términos e Condicións</a>
            </div>
        </div>
    </footer>
</body>
</html>