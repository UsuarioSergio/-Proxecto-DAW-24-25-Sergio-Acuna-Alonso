<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
requerirCliente();

$idCliente = (int) $_SESSION['actor_id'];

$stmtSub = $pdo->prepare("
    SELECT sub.*, ts.nombre_plan, ts.max_fotos, ts.max_videos
    FROM Suscripcion sub
    INNER JOIN TipoSuscripcion ts ON sub.id_tipo = ts.id_tipo
    WHERE sub.id_cliente = ? AND sub.estado = 'activa'
");
$stmtSub->execute([$idCliente]);
$sub = $stmtSub->fetch() ?: [
    'nombre_plan' => 'Sen plan activo',
    'max_fotos' => 0,
    'max_videos' => 0,
    'fecha_fin' => date('Y-m-d')
];

$categorias = $pdo->query("SELECT * FROM Productos")->fetchAll();

$stmtSrv = $pdo->prepare("
    SELECT s.*, p.nombre_categoria, m.url_archivo
    FROM Servicios s
    INNER JOIN Productos p ON s.id_producto = p.id_producto
    LEFT JOIN Multimedia m ON s.id_servicio = m.id_servicio AND m.es_portada = TRUE
    WHERE s.id_cliente = ?
    ORDER BY s.creado_en DESC
");
$stmtSrv->execute([$idCliente]);
$servicios = $stmtSrv->fetchAll();

$fotosUsadas = count($servicios);
?>
<!DOCTYPE html>
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Provedores - Arosa Vodas</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    <header class="navbar">
        <div class="nav-container">
            <div class="brand-group">
                <a href="index.php" class="logo">💍 Arosa Vodas</a>
                <span class="role-badge">Provedor</span>
            </div>
            <nav class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="provedores.php">Catálogo</a>
                <a href="panel-provedor.php" class="active">O Meu Panel</a>
                <div class="user-profile-menu">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['actor_nombre'] ?? '') ?></span>
                    <a href="acciones/logout.php" class="btn-logout">Sair</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="subscription-banner" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
            <div>
                <div class="plan-tag-wrapper">
                    <span class="plan-tag"><?= htmlspecialchars($sub['nombre_plan']) ?> Activo</span>
                    <span class="renewal-info">
                        Renovación: <?= date('d/m/Y', strtotime($sub['fecha_fin'])) ?>
                    </span>
                </div>
                <h2>Xestión do Perfil e Catálogo</h2>
                <p style="font-size:0.9rem; color:var(--text-muted);">
                    Estás utilizando <strong><?= $fotosUsadas ?> de <?= (int) $sub['max_fotos'] ?> imaxes/servizos</strong> permitidos.
                </p>
            </div>

            <?php if ((int) ($sub['id_tipo'] ?? 1) !== 2): ?>
                <form action="acciones/crear_pago_stripe.php" method="POST">
                    <input type="hidden" name="id_tipo" value="2">
                    <button type="submit" class="btn-primary">⭐ Mellorar a Plan Profesional (19,99 €/mes)</button>
                </form>
            <?php endif; ?>
        </section>

        <div id="panel-alert">
            <?php if (isset($_GET['ok']) && $_GET['ok'] === 'plan_actualizado'): ?>
                <div style="background:#f0fff4; color:#276749; border:1px solid #9ae6b4; padding:15px; border-radius:8px; margin-bottom:20px;">
                    ✅ Pagamento confirmado con Stripe. O teu Plan Profesional xa está activo.
                </div>
            <?php elseif (isset($_GET['erro']) && $_GET['erro'] === 'limite_plan_superado'): ?>
                <div style="background:#fff5f5; color:#c53030; border:1px solid #feb2b2; padding:15px; border-radius:8px; margin-bottom:20px;">
                    ⚠️ Alcanzaches o límite máximo do teu plan.
                </div>
            <?php elseif (isset($_GET['erro']) && $_GET['erro'] === 'pago_cancelado'): ?>
                <div style="background:#fffaf0; color:#9c4221; border:1px solid #fbd38d; padding:15px; border-radius:8px; margin-bottom:20px;">
                    ℹ️ Cancelaches o proceso de pagamento en Stripe.
                </div>
            <?php elseif (!empty($_GET['erro'])): ?>
                <div style="background:#fff5f5; color:#c53030; border:1px solid #feb2b2; padding:15px; border-radius:8px; margin-bottom:20px;">
                    ⚠️ Non se puido completar a operación do plan (<?= htmlspecialchars($_GET['erro']) ?>).
                </div>
            <?php endif; ?>
        </div>

        <div class="dashboard-grid">
            <section class="panel-card">
                <div class="card-header">
                    <h3 id="form-title">➕ Engadir Novo Servizo</h3>
                </div>

                <form action="acciones/crud_servicios.php" method="POST" enctype="multipart/form-data" class="panel-form" id="service-form">
                    <input type="hidden" name="accion" id="form-accion" value="crear">
                    <input type="hidden" name="servizo_id" id="servizo-id" value="">

                    <div class="form-group">
                        <label for="servizo-nome">Título do Servizo *</label>
                        <input type="text" id="servizo-nome" name="servizo-nome" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="servizo-categoria">Categoría *</label>
                            <select id="servizo-categoria" name="servizo-categoria" required>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= (int) $cat['id_producto'] ?>"><?= htmlspecialchars($cat['nombre_categoria']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="servizo-precio">Prezo Base (€) *</label>
                            <input type="number" id="servizo-precio" name="servizo-precio" min="0" step="0.01" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="servizo-desc">Descripción *</label>
                        <textarea id="servizo-desc" name="servizo-desc" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="servizo-files">Imaxe de Portada</label>
                        <div class="dropzone">
                            <p>📤 Selecciona unha imaxe (JPG, PNG)</p>
                            <input type="file" id="servizo-files" name="servizo-files" class="file-input-hidden" accept="image/*">
                        </div>
                    </div>

                    <div style="display:flex; gap:10px; margin-top:20px;">
                        <button type="submit" class="btn-primary">Gardar Servizo</button>
                        <button type="button" id="btn-reset-form" class="btn-secondary">Cancelar / Novo</button>
                    </div>
                </form>
            </section>

            <section class="panel-card">
                <div class="card-header">
                    <h3>📋 Servizos Publicados (<?= $fotosUsadas ?>)</h3>
                </div>

                <div class="services-wrapper">
                    <?php if (empty($servicios)): ?>
                        <p style="color:var(--text-muted); font-size:0.9rem;">Aínda non publicaches ningún servizo.</p>
                    <?php else: ?>
                        <?php foreach ($servicios as $srv): ?>
                            <?php $srvJson = htmlspecialchars(json_encode($srv, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8'); ?>
                            <article class="service-item" data-service-id="<?= (int) $srv['id_servicio'] ?>">
                                <div class="service-thumb" style="background-image: url('<?= htmlspecialchars($srv['url_archivo'] ?? '') ?>');"></div>
                                <div class="service-info">
                                    <span style="font-size:0.7rem; color:var(--primary); font-weight:700; text-transform:uppercase;">
                                        <?= htmlspecialchars($srv['nombre_categoria']) ?>
                                    </span>
                                    <h4><?= htmlspecialchars($srv['titulo']) ?></h4>
                                    <p style="font-weight:700; color:var(--primary-dark);"><?= number_format((float) $srv['precio'], 2, ',', '.') ?> €</p>
                                    <p style="font-size:0.8rem; color:var(--text-muted);"><?= htmlspecialchars($srv['descripcion']) ?></p>
                                </div>
                                <div class="service-actions">
                                    <button type="button" class="btn-icon btn-edit-service" data-service="<?= $srvJson ?>">✏️ Editar</button>
                                    <button type="button" class="btn-icon btn-delete-service" data-id="<?= (int) $srv['id_servicio'] ?>" style="color:#c53030;">🗑️ Borrar</button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('btn-reset-form')?.addEventListener('click', () => {
                document.getElementById('form-title').textContent = '➕ Engadir Novo Servizo';
                document.getElementById('form-accion').value = 'crear';
                document.getElementById('servizo-id').value = '';
                document.getElementById('service-form').reset();
            });
        });
    </script>
    <script src="js/app.js"></script>
</body>
</html>