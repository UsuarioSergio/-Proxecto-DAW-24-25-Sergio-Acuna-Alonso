<?php
session_start();
require_once 'config/db.php';

$idServicio = intval($_GET['id'] ?? 0);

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
            <a href="index.php" class="logo">ðŸ’ Arosa Vodas</a>
            <nav class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="provedores.php" class="active">Provedores</a>
                <?php if (isset($_SESSION['actor_id'])): ?>
                    <a href="acciones/logout.php" class="btn-logout">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="btn-secondary">Iniciar SesiÃ³n</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container" style="margin:40px auto;">
        <a href="provedores.php" style="color:var(--primary); text-decoration:none; font-weight:600;">â† Volver ao catÃ¡logo</a>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:30px; margin-top:20px; background:white; padding:30px; border-radius:12px; border:1px solid var(--border);">
            <div style="height:340px; border-radius:12px; background-size:cover; background-position:center; background-image:url('<?= htmlspecialchars($servicio['url_archivo']) ?>');"></div>
            <div>
                <span style="color:var(--primary); font-weight:700; font-size:0.8rem; text-transform:uppercase;"><?= htmlspecialchars($servicio['nombre_categoria']) ?></span>
                <h1 style="margin:8px 0;"><?= htmlspecialchars($servicio['titulo']) ?></h1>
                <p style="color:var(--text-muted); margin-bottom:15px;">
                    Provedor: <strong><?= htmlspecialchars($servicio['nombre_comercial']) ?></strong> Â· <?= htmlspecialchars($servicio['ubicacion']) ?> Â· ðŸ“ž <?= htmlspecialchars($servicio['telefono']) ?>
                </p>
                <p style="font-size:1.5rem; font-weight:700; color:var(--primary-dark); margin-bottom:20px;"><?= number_format($servicio['precio'], 2, ',', '.') ?> â‚¬</p>
                <p><?= nl2br(htmlspecialchars($servicio['descripcion'])) ?></p>
            </div>
        </div>

        <section style="margin-top:40px; background:white; padding:30px; border-radius:12px; border:1px solid var(--border);">
            <h2 style="margin-bottom:20px;">ValoraciÃ³ns de Parellas (<?= count($resenas) ?>)</h2>

            <?php if (isset($_SESSION['actor_rol']) && $_SESSION['actor_rol'] === 'usuario'): ?>
                <form action="acciones/gardar_resena.php" method="POST" class="auth-form" style="margin-bottom:30px; padding-bottom:20px; border-bottom:1px solid var(--border);">
                    <input type="hidden" name="id_servicio" value="<?= $idServicio ?>">
                    <div class="form-group">
                        <label>PuntuaciÃ³n (1 a 5)</label>
                        <select name="puntuacion" style="padding:10px; border-radius:8px; border:1px solid var(--border);">
                            <option value="5">â­â­â­â­â­ (5)</option>
                            <option value="4">â­â­â­â­ (4)</option>
                            <option value="3">â­â­â­ (3)</option>
                            <option value="2">â­â­ (2)</option>
                            <option value="1">â­ (1)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Comentario</label>
                        <textarea name="comentario" rows="3" required style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--border);"></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Publicar ReseÃ±a</button>
                </form>
            <?php endif; ?>

            <?php if (empty($resenas)): ?>
                <p style="color:var(--text-muted);">AÃ­nda non hai reseÃ±as neste servizo.</p>
            <?php else: ?>
                <?php foreach ($resenas as $r): ?>
                    <div style="padding:14px 0; border-bottom:1px solid var(--border);">
                        <strong><?= htmlspecialchars($r['nombre']) ?></strong> Â· <span><?= str_repeat('â­', (int)$r['puntuacion']) ?></span>
                        <p style="margin-top:5px;"><?= htmlspecialchars($r['comentario']) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>