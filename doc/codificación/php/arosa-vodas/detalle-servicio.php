<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

$idServicio = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT s.*, p.nombre_categoria, c.nombre_comercial, c.telefono, c.ubicacion, m.url_archivo
    FROM Servicios s
    INNER JOIN Productos p ON s.id_producto = p.id_producto
    INNER JOIN Cliente c ON s.id_cliente = c.id_cliente
    LEFT JOIN Multimedia m ON s.id_servicio = m.id_servicio AND m.es_portada = TRUE
    WHERE s.id_servicio = ?
");
$stmt->execute([$idServicio]);
$servicio = $stmt->fetch();

if (!$servicio) {
    die("Servizo non atopado.");
}

$stmtRes = $pdo->prepare("
    SELECT r.*, u.nombre
    FROM Resenas r
    INNER JOIN Usuario u ON r.id_usuario = u.id_usuario
    WHERE r.id_servicio = ?
    ORDER BY r.fecha DESC
");
$stmtRes->execute([$idServicio]);
$resenas = $stmtRes->fetchAll();

$portada = !empty($servicio['url_archivo'])
    ? $servicio['url_archivo']
    : 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80';
?>
<!DOCTYPE html>
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($servicio['titulo']) ?> - Arosa Vodas</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <header class="navbar">
        <div class="nav-container">
            <div class="brand-group">
                <a href="index.php" class="logo">Arosa Vodas</a>
                <?php if (isset($_SESSION['actor_rol'])): ?>
                    <span class="role-badge"><?= $_SESSION['actor_rol'] === 'cliente' ? 'Provedor' : 'Parella' ?></span>
                <?php endif; ?>
            </div>
            <nav class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="provedores.php" class="active">Provedores</a>
                <?php if (isset($_SESSION['actor_id'])): ?>
                    <?php if ($_SESSION['actor_rol'] === 'cliente'): ?>
                        <a href="panel-provedor.php" class="btn-primary">O Meu Panel</a>
                    <?php endif; ?>
                    <div class="user-profile-menu">
                        <span class="user-name">Ola, <?= htmlspecialchars($_SESSION['actor_nombre']) ?></span>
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
        <a href="provedores.php" style="color:var(--primary); text-decoration:none; font-weight:600;">← Volver ao catálogo</a>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:30px; margin-top:20px; background:white; padding:30px; border-radius:12px; border:1px solid var(--border);">
            <div style="height:340px; border-radius:12px; background-size:cover; background-position:center; background-image:url('<?= htmlspecialchars($portada) ?>');"></div>
            <div>
                <span style="color:var(--primary); font-weight:700; font-size:0.8rem; text-transform:uppercase;"><?= htmlspecialchars($servicio['nombre_categoria']) ?></span>
                <h1 style="margin:8px 0;"><?= htmlspecialchars($servicio['titulo']) ?></h1>
                <p style="color:var(--text-muted); margin-bottom:15px;">
                    Provedor: <strong><?= htmlspecialchars($servicio['nombre_comercial']) ?></strong> · <?= htmlspecialchars($servicio['ubicacion']) ?> · 📞 <?= htmlspecialchars($servicio['telefono']) ?>
                </p>
                <p style="font-size:1.5rem; font-weight:700; color:var(--primary-dark); margin-bottom:20px;"><?= number_format((float) $servicio['precio'], 2, ',', '.') ?> €</p>
                <p><?= nl2br(htmlspecialchars($servicio['descripcion'])) ?></p>
            </div>
        </div>

        <section style="margin-top:40px; background:white; padding:30px; border-radius:12px; border:1px solid var(--border);">
            <h2 style="margin-bottom:20px;">Valoracións de Parellas (<?= count($resenas) ?>)</h2>

            <?php if (isset($_SESSION['actor_rol']) && $_SESSION['actor_rol'] === 'usuario'): ?>
                <form action="acciones/gardar_resena.php" method="POST" class="auth-form" style="margin-bottom:30px; padding-bottom:20px; border-bottom:1px solid var(--border);">
                    <input type="hidden" name="id_servicio" value="<?= $idServicio ?>">
                    <div class="form-group">
                        <label for="puntuacion">Puntuación (1 a 5)</label>
                        <select id="puntuacion" name="puntuacion" style="padding:10px; border-radius:8px; border:1px solid var(--border);">
                            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                            <option value="2">⭐⭐ (2)</option>
                            <option value="1">⭐ (1)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="comentario">Comentario</label>
                        <textarea id="comentario" name="comentario" rows="3" required style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--border);"></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Publicar Reseña</button>
                </form>
            <?php elseif (!isset($_SESSION['actor_id'])): ?>
                <p style="color:var(--text-muted); margin-bottom:20px;">
                    <a href="login.php" style="color:var(--primary); font-weight:600;">Inicia sesión</a> como parella para publicar unha reseña.
                </p>
            <?php endif; ?>

            <div class="reviews-list">
                <?php if (empty($resenas)): ?>
                    <p style="color:var(--text-muted);">Aínda non hai reseñas neste servizo.</p>
                <?php else: ?>
                    <?php foreach ($resenas as $r): ?>
                        <div style="padding:14px 0; border-bottom:1px solid var(--border);">
                            <strong><?= htmlspecialchars($r['nombre']) ?></strong> · <span><?= str_repeat('⭐', (int) $r['puntuacion']) ?></span>
                            <p style="margin-top:5px;"><?= htmlspecialchars($r['comentario']) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <script src="js/app.js"></script>
</body>
</html>