<?php
session_start();
require_once 'config/db.php';

$categorias = $pdo->query("SELECT * FROM Productos")->fetchAll();
$catFiltro = $_GET['categoria'] ?? '';
$precioMax = !empty($_GET['precio_max']) ? floatval($_GET['precio_max']) : 999999;

$sql = "
    SELECT s.*, p.nombre_categoria, c.nombre_comercial, c.ubicacion,
           m.url_archivo, ts.destacado,
           (SELECT ROUND(AVG(puntuacion), 1) FROM Resenas r WHERE r.id_servicio = s.id_servicio) AS media_puntos
    FROM Servicios s
    INNER JOIN Productos p ON s.id_producto = p.id_producto
    INNER JOIN Cliente c ON s.id_cliente = c.id_cliente
    INNER JOIN Suscripcion sub ON c.id_cliente = sub.id_cliente AND sub.estado = 'activa'
    INNER JOIN TipoSuscripcion ts ON sub.id_tipo = ts.id_tipo
    LEFT JOIN Multimedia m ON s.id_servicio = m.id_servicio AND m.es_portada = TRUE
    WHERE s.precio <= ?
";
$params = [$precioMax];

if (!empty($catFiltro)) {
    $sql .= " AND p.slug = ?";
    $params[] = $catFiltro;
}

$sql .= " ORDER BY ts.destacado DESC, s.creado_en DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resultados = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CatÃ¡logo de Provedores - Arosa Vodas</title>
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
                    <?php if ($_SESSION['actor_rol'] === 'cliente'): ?>
                        <a href="panel-provedor.php" class="btn-primary">O Meu Panel</a>
                    <?php else: ?>
                        <span class="user-name">Ola, <?= htmlspecialchars($_SESSION['actor_nombre']) ?></span>
                    <?php endif; ?>
                    <a href="acciones/logout.php" class="btn-logout">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="btn-secondary">Iniciar SesiÃ³n</a>
                    <a href="rexistro.php" class="btn-primary">Rexistrarse</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <section class="catalog-header">
        <div class="container">
            <h1>CatÃ¡logo de Provedores</h1>
            <p>Filtra e compara servizos na RÃ­a de Arousa</p>
        </div>
    </section>

    <main class="container catalog-section">
        <aside class="filters-sidebar">
            <h3 style="margin-bottom:15px;">Filtrar</h3>
            <form method="GET" action="provedores.php" class="auth-form">
                <div class="form-group">
                    <label>CategorÃ­a</label>
                    <select name="categoria" style="width:100%; padding:10px; border-radius:12px; border:1px solid var(--border);">
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['slug'] ?>" <?= $catFiltro === $cat['slug'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Prezo MÃ¡ximo (â‚¬)</label>
                    <input type="number" name="precio_max" value="<?= isset($_GET['precio_max']) ? htmlspecialchars($_GET['precio_max']) : '' ?>" placeholder="Ex. 1500">
                </div>

                <button type="submit" class="btn-primary btn-full">Aplicar Filtros</button>
            </form>
        </aside>

        <section class="providers-grid">
            <?php if (empty($resultados)): ?>
                <p>Non hai servizos que coincidan cos filtros.</p>
            <?php else: ?>
                <?php foreach ($resultados as $item): ?>
                    <article class="provider-card">
                        <div class="card-image" style="background-image: url('<?= htmlspecialchars($item['url_archivo']) ?>');"></div>
                        <div class="card-body">
                            <span style="font-size:0.75rem; color:var(--primary); font-weight:700; text-transform:uppercase;">
                                <?= htmlspecialchars($item['nombre_categoria']) ?>
                            </span>
                            <h3><?= htmlspecialchars($item['titulo']) ?></h3>
                            <p style="font-size:0.85rem; color:var(--text-muted); margin:6px 0 10px;">
                                <?= htmlspecialchars($item['nombre_comercial']) ?> Â· â­ <?= $item['media_puntos'] ?? 'Novo' ?>
                            </p>
                            <p style="font-size:0.88rem; margin-bottom:15px; flex-grow:1;">
                                <?= htmlspecialchars(substr($item['descripcion'], 0, 100)) ?>...
                            </p>
                            <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border); padding-top:12px;">
                                <strong style="color:var(--primary-dark); font-size:1.1rem;"><?= number_format($item['precio'], 2, ',', '.') ?> â‚¬</strong>
                                <a href="detalle-servicio.php?id=<?= $item['id_servicio'] ?>" class="btn-primary" style="padding:7px 14px; font-size:0.85rem;">Ver Detalle</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>