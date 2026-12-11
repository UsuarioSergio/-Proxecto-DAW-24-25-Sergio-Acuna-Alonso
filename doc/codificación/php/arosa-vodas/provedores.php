<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

$categorias = $pdo->query("SELECT * FROM Productos ORDER BY nombre_categoria ASC")->fetchAll();

$busqueda  = trim($_GET['q'] ?? '');
$catFiltro = trim($_GET['categoria'] ?? '');
$precioMax = (!empty($_GET['precio_max']) && is_numeric($_GET['precio_max']))
    ? (float) $_GET['precio_max']
    : null;

$sql = "
    SELECT s.*, p.nombre_categoria, c.nombre_comercial, c.ubicacion,
           m.url_archivo, ts.destacado,
           (SELECT ROUND(AVG(puntuacion), 1) FROM Resenas r WHERE r.id_servicio = s.id_servicio) AS media_puntos,
           (SELECT COUNT(*) FROM Resenas r WHERE r.id_servicio = s.id_servicio) AS total_resenas
    FROM Servicios s
    INNER JOIN Productos p ON s.id_producto = p.id_producto
    INNER JOIN Cliente c ON s.id_cliente = c.id_cliente
    INNER JOIN Suscripcion sub ON c.id_cliente = sub.id_cliente AND sub.estado = 'activa'
    INNER JOIN TipoSuscripcion ts ON sub.id_tipo = ts.id_tipo
    LEFT JOIN Multimedia m ON s.id_servicio = m.id_servicio AND m.es_portada = TRUE
    WHERE 1=1
";
$params = [];

if ($busqueda !== '') {
    $sql .= " AND (s.titulo LIKE ? OR c.nombre_comercial LIKE ? OR s.descripcion LIKE ?)";
    $like = '%' . $busqueda . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($catFiltro !== '') {
    $sql .= " AND p.slug = ?";
    $params[] = $catFiltro;
}

if ($precioMax !== null) {
    $sql .= " AND s.precio <= ?";
    $params[] = $precioMax;
}

$sql .= " ORDER BY ts.destacado DESC, s.creado_en DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resultados = $stmt->fetchAll();

$esAjax = (isset($_GET['ajax']) && $_GET['ajax'] === '1')
    || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

if ($esAjax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['servicios' => $resultados]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Provedores - Arosa Vodas</title>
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

    <section class="catalog-header">
        <div class="container">
            <h1>Atopa os Mellores Provedores para a túa Voda</h1>
            <p>Filtra por categoría, prezo ou nome e ponte en contacto directo cos profesionais da Ría de Arousa.</p>
        </div>
    </section>

    <section class="container section catalog-section">
        <aside class="filters-sidebar">
            <h3 style="margin-bottom:15px;">Filtrar Provedores</h3>

            <form method="GET" action="provedores.php" class="auth-form">
                <div class="form-group">
                    <label for="search-input">Buscar por nome</label>
                    <input type="text" id="search-input" name="q" value="<?= htmlspecialchars($busqueda) ?>" placeholder="Ex. Pazo, Fotografía...">
                </div>

                <div class="form-group">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" style="width:100%; padding:11px 14px; border-radius:12px; border:1px solid var(--border); font-family:inherit;">
                        <option value="">Todas as categorías</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['slug']) ?>" <?= $catFiltro === $cat['slug'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="precio_max">Prezo máximo (€)</label>
                    <input type="number" id="precio_max" name="precio_max" min="0" step="10" value="<?= $precioMax !== null ? htmlspecialchars((string) $precioMax) : '' ?>" placeholder="Ex. 1500">
                </div>

                <button type="submit" class="btn-primary btn-full">Aplicar Filtros</button>
                <a href="provedores.php" class="btn-secondary btn-full" style="display:block; text-align:center; margin-top:10px;">Limpar Filtros</a>
            </form>
        </aside>

        <main class="providers-grid">
            <?php if (empty($resultados)): ?>
                <div style="grid-column: 1 / -1; background:white; border:1px solid var(--border); border-radius:12px; padding:30px; text-align:center;">
                    <p style="color:var(--text-muted);">Non se atoparon servizos cos filtros seleccionados.</p>
                </div>
            <?php else: ?>
                <?php foreach ($resultados as $item): ?>
                    <?php
                    $portada = !empty($item['url_archivo'])
                        ? $item['url_archivo']
                        : 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80';
                    ?>
                    <article class="provider-card">
                        <div class="card-image" style="position:relative; background-image: url('<?= htmlspecialchars($portada) ?>');">
                            <?php if (!empty($item['destacado'])): ?>
                                <span class="badge" style="position:absolute; top:12px; left:12px; background:var(--primary); color:white; padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:700;">Destacado</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <span class="category-tag" style="font-size:0.75rem; color:var(--primary); font-weight:700; text-transform:uppercase;">
                                <?= htmlspecialchars($item['nombre_categoria']) ?>
                            </span>
                            <h2><?= htmlspecialchars($item['titulo']) ?></h2>
                            <p class="location-text" style="font-size:0.85rem; color:var(--text-muted); margin:4px 0 8px;">
                                🏢 <?= htmlspecialchars($item['nombre_comercial']) ?> · 📍 <?= htmlspecialchars($item['ubicacion']) ?>
                            </p>
                            <p class="description" style="font-size:0.88rem; margin-bottom:14px; flex-grow:1;">
                                <?= htmlspecialchars(mb_strimwidth($item['descripcion'], 0, 110, '...')) ?>
                            </p>
                            <div class="card-footer" style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border); padding-top:12px; gap:10px;">
                                <div>
                                    <strong style="display:block; color:var(--primary-dark); font-size:1.05rem;">
                                        <?= number_format((float) $item['precio'], 2, ',', '.') ?> €
                                    </strong>
                                    <span class="rating" style="font-size:0.8rem; color:var(--text-muted);">
                                        <?= $item['media_puntos'] ? '⭐ ' . $item['media_puntos'] . ' (' . (int) $item['total_resenas'] . ')' : '⭐ Novo' ?>
                                    </span>
                                </div>
                                <a href="detalle-servicio.php?id=<?= (int) $item['id_servicio'] ?>" class="btn-primary" style="padding:7px 14px; font-size:0.85rem;">Ver Detalle</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="js/app.js"></script>
</body>
</html>