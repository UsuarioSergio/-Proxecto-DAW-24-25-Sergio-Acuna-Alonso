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
    <title>Política de Privacidade - Arosa Vodas</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <header class="navbar">
        <div class="nav-container">
            <div class="brand-group">
                <a href="index.php" class="logo">💍 Arosa Vodas</a>
                <?php if (isset($_SESSION['actor_rol'])): ?>
                    <span class="role-badge"><?= $_SESSION['actor_rol'] === 'cliente' ? 'Provedor' : 'Parella' ?></span>
                <?php endif; ?>
            </div>
            <nav class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="provedores.php">Provedores</a>
                <?php if (isset($_SESSION['actor_id'])): ?>
                    <?php if (($_SESSION['actor_rol'] ?? '') === 'cliente'): ?>
                        <a href="panel-provedor.php" class="btn-primary">O Meu Panel</a>
                    <?php endif; ?>
                    <div class="user-profile-menu">
                        <span class="user-name">Ola, <?= htmlspecialchars($_SESSION['actor_nombre'] ?? '') ?></span>
                        <a href="acciones/logout.php" class="btn-logout">Sair</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn-secondary">Iniciar Sesión</a>
                    <a href="rexistro.php" class="btn-primary">Rexistrarse</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container" style="margin:40px auto;">
        <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:32px; box-shadow:var(--shadow);">
            <h1 style="margin-bottom:16px;">Política de Privacidade</h1>
            <p style="color:var(--text-muted); margin-bottom:20px;">Última actualización: 2026 · Proxecto DAW Arosa Vodas</p>

            <h3 style="margin:20px 0 8px;">1. Responsable e finalidade dos datos</h3>
            <p style="margin-bottom:14px;">Os datos facilitados nos formularios de rexistro, contacto ou publicación de servizos empréganse unicamente para xestionar as contas de parellas e provedores, publicar servizos no catálogo e amosar valoracións na plataforma.</p>

            <h3 style="margin:20px 0 8px;">2. Conservación e seguridade</h3>
            <p style="margin-bottom:14px;">Os contrasinais gárdanse cifrados e o acceso aos paneis restrínxese segundo o rol da sesión iniciada.</p>

            <h3 style="margin:20px 0 8px;">3. Dereitos das persoas usuarias</h3>
            <p>Podes solicitar a modificación ou eliminación dos teus datos de conta a través dos canais habilitados no proxecto.</p>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>