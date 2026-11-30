<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
requerirCliente();

$idCliente = $_SESSION['actor_id'];

$stmtSub = $pdo->prepare("
    SELECT sub.*, ts.nombre_plan, ts.max_fotos, ts.max_videos
    FROM Suscripcion sub
    INNER JOIN TipoSuscripcion ts ON sub.id_tipo = ts.id_tipo
    WHERE sub.id_cliente = ? AND sub.estado = 'activa'
");
$stmtSub->execute([$idCliente]);
$sub = $stmtSub->fetch();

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
                <a href="index.php" class="logo">ðŸ’ Arosa Vodas</a>
                <span class="role-badge">Provedor</span>
            </div>
            <nav class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="provedores.php">CatÃ¡logo</a>
                <a href="panel-provedor.php" class="active">O Meu Panel</a>
                <div class="user-profile-menu">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['actor_nombre']) ?></span>
                    <a href="acciones/logout.php" class="btn-logout">Sair</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="subscription-banner">
            <span class="plan-tag"><?= htmlspecialchars($sub['nombre_plan']) ?> Activo</span>
            <span style="font-size:0.8rem; color:var(--text-muted); margin-left:10px;">
                RenovaciÃ³n: <?= date('d/m/Y', strtotime($sub['fecha_fin'])) ?>
            </span>
            <h2 style="margin-top:6px;">XestiÃ³n do Perfil e CatÃ¡logo</h2>
            <p style="font-size:0.9rem; color:var(--text-muted);">
                EstÃ¡s utilizando <strong><?= $fotosUsadas ?> de <?= $sub['max_fotos'] ?> imaxes/servizos</strong> permitidos.
            </p>
        </section>

        <?php if (isset($_GET['erro']) && $_GET['erro'] === 'limite_plan_superado'): ?>
            <div style="background:#fff5f5; color:#c53030; padding:15px; border-radius:8px; margin-bottom:20px;">
                âš ï¸ Alcanzaches o lÃ­mite mÃ¡ximo do teu plan.
            </div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <section class="panel-card">
                <div class="card-header">
                    <h3 id="form-title">âž• Engadir Novo Servizo</h3>
                </div>

                <form action="acciones/crud_servicios.php" method="POST" enctype="multipart/form-data" class="panel-form" id="service-form">
                    <input type="hidden" name="accion" id="form-accion" value="crear">
                    <input type="hidden" name="servizo_id" id="servizo-id" value="">

                    <div class="form-group">
                        <label for="servizo-nome">TÃ­tulo do Servizo *</label>
                        <input type="text" id="servizo-nome" name="servizo-nome" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="servizo-categoria">CategorÃ­a *</label>
                            <select id="servizo-categoria" name="servizo-categoria" required>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id_producto'] ?>"><?= htmlspecialchars($cat['nombre_categoria']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="servizo-precio">Prezo Base (â‚¬) *</label>
                            <input type="number" id="servizo-precio" name="servizo-precio" min="0" step="0.01" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="servizo-desc">DescripciÃ³n *</label>
                        <textarea id="servizo-desc" name="servizo-desc" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Imaxe de Portada</label>
                        <div class="dropzone">
                            <p>ðŸ“¤ Selecciona unha imaxe (JPG, PNG)</p>
                            <input type="file" name="servizo-files" class="file-input-hidden" accept="image/*">
                        </div>
                    </div>

                    <div style="display:flex; gap:10px; margin-top:20px;">
                        <button type="submit" class="btn-primary">Gardar Servizo</button>
                        <button type="button" class="btn-secondary" onclick="resetForm()">Cancelar / Novo</button>
                    </div>
                </form>
            </section>

            <section class="panel-card">
                <div class="card-header">
                    <h3>ðŸ“‹ Servizos Publicados (<?= $fotosUsadas ?>)</h3>
                </div>

                <div class="services-wrapper">
                    <?php if (empty($servicios)): ?>
                        <p style="color:var(--text-muted); font-size:0.9rem;">AÃ­nda non publicaches ningÃºn servizo.</p>
                    <?php else: ?>
                        <?php foreach ($servicios as $srv): ?>
                            <article class="service-item">
                                <div class="service-thumb" style="background-image: url('<?= htmlspecialchars($srv['url_archivo']) ?>');"></div>
                                <div class="service-info">
                                    <span style="font-size:0.7rem; color:var(--primary); font-weight:700; text-transform:uppercase;">
                                        <?= htmlspecialchars($srv['nombre_categoria']) ?>
                                    </span>
                                    <h4><?= htmlspecialchars($srv['titulo']) ?></h4>
                                    <p style="font-weight:700; color:var(--primary-dark);"><?= number_format($srv['precio'], 2, ',', '.') ?> â‚¬</p>
                                    <p style="font-size:0.8rem; color:var(--text-muted);"><?= htmlspecialchars($srv['descripcion']) ?></p>
                                </div>
                                <div class="service-actions">
                                    <button type="button" class="btn-icon" onclick='editService(<?= json_encode($srv) ?>)'>âœï¸ Editar</button>
                                    <a href="acciones/crud_servicios.php?accion=borrar&id=<?= $srv['id_servicio'] ?>" class="btn-icon" style="text-decoration:none; color:#c53030;" onclick="return confirm('Seguro que queres eliminar este servizo?')">ðŸ—‘ï¸ Borrar</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <script>
        function editService(srv) {
            document.getElementById('form-title').innerText = 'âœï¸ Editando: ' + srv.titulo;
            document.getElementById('form-accion').value = 'editar';
            document.getElementById('servizo-id').value = srv.id_servicio;
            document.getElementById('servizo-nome').value = srv.titulo;
            document.getElementById('servizo-categoria').value = srv.id_producto;
            document.getElementById('servizo-precio').value = srv.precio;
            document.getElementById('servizo-desc').value = srv.descripcion;
            window.scrollTo({ top: 100, behavior: 'smooth' });
        }

        function resetForm() {
            document.getElementById('form-title').innerText = 'âž• Engadir Novo Servizo';
            document.getElementById('form-accion').value = 'crear';
            document.getElementById('servizo-id').value = '';
            document.getElementById('service-form').reset();
        }
    </script>
</body>
</html>