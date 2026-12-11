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
    <title>Arosa Vodas - O teu portal de vodas na Ría de Arousa</title>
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
                <a href="index.php" class="active">Inicio</a>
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

    <section class="hero">
        <div class="hero-content">
            <h1>A voda dos teus soños na Ría de Arousa</h1>
            <p>Conecta cos mellores pazos, fotógrafos, caterings e profesionais locais para o teu gran día.</p>
            <div class="hero-buttons">
                <a href="provedores.php" class="btn-primary btn-large">Explorar Catálogo</a>
                <a href="rexistro.php" class="btn-secondary btn-large" style="background:white;">Crear Conta</a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="js/app.js"></script>
</body>
</html>