<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/db.php';
require_once '../includes/auth_check.php';
requerirCliente();

$idCliente = (int) $_SESSION['actor_id'];
$accion = $_POST['accion'] ?? ($_GET['accion'] ?? '');

$esAjax = (isset($_POST['ajax']) && $_POST['ajax'] === '1')
    || (isset($_GET['ajax']) && $_GET['ajax'] === '1')
    || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

$responder = function (bool $ok, string $mensaje, string $redirectUrl = '../panel-provedor.php', array $extra = [], int $status = 200) use ($esAjax) {
    if ($esAjax) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_merge(['ok' => $ok, 'mensaje' => $mensaje], $extra));
        exit;
    }
    header("Location: $redirectUrl");
    exit;
};

/* ==========================================================================
   LISTAR SERVIZOS DO PROVEDOR (PARA ACTUALIZAR PANEL POR AJAX)
   ========================================================================== */
if ($accion === 'listar') {
    $stmt = $pdo->prepare("
        SELECT s.*, p.nombre_categoria, m.url_archivo
        FROM Servicios s
        INNER JOIN Productos p ON s.id_producto = p.id_producto
        LEFT JOIN Multimedia m ON s.id_servicio = m.id_servicio AND m.es_portada = TRUE
        WHERE s.id_cliente = ?
        ORDER BY s.creado_en DESC
    ");
    $stmt->execute([$idCliente]);
    $servicios = $stmt->fetchAll();

    $responder(true, 'Listaxe actualizada.', '../panel-provedor.php', ['servicios' => $servicios]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $responder(false, 'Método non permitido.', '../panel-provedor.php', [], 405);
}

/* ==========================================================================
   BORRAR SERVIZO
   ========================================================================== */
if ($accion === 'borrar') {
    $idServicio = (int) ($_POST['id'] ?? ($_GET['id'] ?? 0));
    if ($idServicio <= 0) {
        $responder(false, 'ID de servizo non válido.', '../panel-provedor.php', [], 400);
    }

    $stmtCheck = $pdo->prepare("SELECT id_servicio FROM Servicios WHERE id_servicio = ? AND id_cliente = ?");
    $stmtCheck->execute([$idServicio, $idCliente]);
    if (!$stmtCheck->fetch()) {
        $responder(false, 'Non tes permiso para eliminar este servizo.', '../panel-provedor.php', [], 403);
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare("DELETE FROM Multimedia WHERE id_servicio = ?")->execute([$idServicio]);
        $pdo->prepare("DELETE FROM Servicios WHERE id_servicio = ? AND id_cliente = ?")->execute([$idServicio, $idCliente]);
        $pdo->commit();
        $responder(true, 'Servizo eliminado correctamente.', '../panel-provedor.php');
    } catch (Throwable $e) {
        $pdo->rollBack();
        $responder(false, 'Erro ao eliminar o servizo.', '../panel-provedor.php', [], 500);
    }
}

/* ==========================================================================
   CREAR OU EDITAR SERVIZO
   ========================================================================== */
$titulo      = trim($_POST['servizo-nome'] ?? '');
$idProducto  = (int) ($_POST['servizo-categoria'] ?? 0);
$precio      = isset($_POST['servizo-precio']) ? (float) $_POST['servizo-precio'] : -1;
$descripcion = trim($_POST['servizo-desc'] ?? '');
$idServicio  = (int) ($_POST['servizo_id'] ?? 0);

if ($titulo === '' || $idProducto <= 0 || $precio < 0 || $descripcion === '') {
    $responder(false, 'Completa todos os campos obrigatorios do servizo.', '../panel-provedor.php', [], 400);
}

if ($accion === 'crear') {
    $stmtSub = $pdo->prepare("
        SELECT ts.max_fotos
        FROM Suscripcion sub
        INNER JOIN TipoSuscripcion ts ON sub.id_tipo = ts.id_tipo
        WHERE sub.id_cliente = ? AND sub.estado = 'activa'
        LIMIT 1
    ");
    $stmtSub->execute([$idCliente]);
    $sub = $stmtSub->fetch();
    $maxFotos = $sub ? (int) $sub['max_fotos'] : 0;

    $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM Servicios WHERE id_cliente = ?");
    $stmtCount->execute([$idCliente]);
    $actuales = (int) $stmtCount->fetchColumn();

    if ($maxFotos > 0 && $actuales >= $maxFotos) {
        $responder(
            false,
            'Alcanzaches o límite máximo de servizos/imaxes do teu plan.',
            '../panel-provedor.php?erro=limite_plan_superado',
            [],
            403
        );
    }

    $pdo->beginTransaction();
    try {
        $stmtIns = $pdo->prepare("
            INSERT INTO Servicios (id_cliente, id_producto, titulo, descripcion, precio, creado_en)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmtIns->execute([$idCliente, $idProducto, $titulo, $descripcion, $precio]);
        $nuevoId = (int) $pdo->lastInsertId();

        gardarPortadaSeExiste($pdo, $nuevoId, $_FILES['servizo-files'] ?? null);
        $pdo->commit();

        $responder(true, 'Servizo creado correctamente.', '../panel-provedor.php', ['id_servicio' => $nuevoId]);
    } catch (Throwable $e) {
        $pdo->rollBack();
        $responder(false, 'Erro ao gardar o novo servizo.', '../panel-provedor.php', [], 500);
    }
}

if ($accion === 'editar') {
    if ($idServicio <= 0) {
        $responder(false, 'Servizo non válido para editar.', '../panel-provedor.php', [], 400);
    }

    $stmtCheck = $pdo->prepare("SELECT id_servicio FROM Servicios WHERE id_servicio = ? AND id_cliente = ?");
    $stmtCheck->execute([$idServicio, $idCliente]);
    if (!$stmtCheck->fetch()) {
        $responder(false, 'Non tes permiso para editar este servizo.', '../panel-provedor.php', [], 403);
    }

    $pdo->beginTransaction();
    try {
        $stmtUpd = $pdo->prepare("
            UPDATE Servicios
            SET id_producto = ?, titulo = ?, descripcion = ?, precio = ?
            WHERE id_servicio = ? AND id_cliente = ?
        ");
        $stmtUpd->execute([$idProducto, $titulo, $descripcion, $precio, $idServicio, $idCliente]);

        gardarPortadaSeExiste($pdo, $idServicio, $_FILES['servizo-files'] ?? null);
        $pdo->commit();

        $responder(true, 'Servizo actualizado correctamente.', '../panel-provedor.php', ['id_servicio' => $idServicio]);
    } catch (Throwable $e) {
        $pdo->rollBack();
        $responder(false, 'Erro ao actualizar o servizo.', '../panel-provedor.php', [], 500);
    }
}

$responder(false, 'Acción non recoñecida.', '../panel-provedor.php', [], 400);

function gardarPortadaSeExiste(PDO $pdo, int $idServicio, ?array $archivo): void
{
    if (!$archivo || empty($archivo['name']) || (int) $archivo['error'] !== UPLOAD_ERR_OK) {
        return;
    }

    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($extension, $permitidas, true)) {
        return;
    }

    $carpetaUploads = dirname(__DIR__) . '/uploads';
    if (!is_dir($carpetaUploads)) {
        mkdir($carpetaUploads, 0775, true);
    }

    $nomeArquivo = 'srv_' . $idServicio . '_' . uniqid('', true) . '.' . $extension;
    $rutaFisica = $carpetaUploads . '/' . $nomeArquivo;
    $rutaWeb = 'uploads/' . $nomeArquivo;

    if (move_uploaded_file($archivo['tmp_name'], $rutaFisica)) {
        $pdo->prepare("UPDATE Multimedia SET es_portada = FALSE WHERE id_servicio = ?")->execute([$idServicio]);
        $pdo->prepare("
            INSERT INTO Multimedia (id_servicio, url_archivo, tipo, es_portada)
            VALUES (?, ?, 'imaxen', TRUE)
        ")->execute([$idServicio, $rutaWeb]);
    }
}