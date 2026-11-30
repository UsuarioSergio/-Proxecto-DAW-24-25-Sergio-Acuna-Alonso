<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';
requerirCliente();

$idCliente = $_SESSION['actor_id'];
$accion    = $_POST['accion'] ?? $_GET['accion'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($accion === 'crear' || $accion === 'editar')) {
    $titulo      = trim($_POST['servizo-nome']);
    $idProducto  = intval($_POST['servizo-categoria']);
    $precio      = floatval($_POST['servizo-precio']);
    $descripcion = trim($_POST['servizo-desc']);
    $idServicio  = intval($_POST['servizo_id'] ?? 0);

    if ($accion === 'crear') {
        $stmtLim = $pdo->prepare("
            SELECT ts.max_fotos,
                   (SELECT COUNT(*) FROM Multimedia m
                    INNER JOIN Servicios s ON m.id_servicio = s.id_servicio
                    WHERE s.id_cliente = ?) AS fotos_usadas
            FROM Suscripcion sub
            INNER JOIN TipoSuscripcion ts ON sub.id_tipo = ts.id_tipo
            WHERE sub.id_cliente = ? AND sub.estado = 'activa'
        ");
        $stmtLim->execute([$idCliente, $idCliente]);
        $limites = $stmtLim->fetch();

        if ($limites && $limites['fotos_usadas'] >= $limites['max_fotos']) {
            header("Location: ../panel-provedor.php?erro=limite_plan_superado");
            exit();
        }
    }

    $rutaArchivo = null;
    if (isset($_FILES['servizo-files']) && $_FILES['servizo-files']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['servizo-files']['name'], PATHINFO_EXTENSION));
        $nombreFinal = uniqid('media_') . '.' . $ext;
        if (move_uploaded_file($_FILES['servizo-files']['tmp_name'], '../uploads/' . $nombreFinal)) {
            $rutaArchivo = 'uploads/' . $nombreFinal;
        }
    }

    if ($accion === 'crear') {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO Servicios (id_cliente, id_producto, titulo, descripcion, precio) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$idCliente, $idProducto, $titulo, $descripcion, $precio]);
        $nuevoId = $pdo->lastInsertId();

        $urlPortada = $rutaArchivo ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80';
        $stmtMedia = $pdo->prepare("INSERT INTO Multimedia (id_servicio, tipo, url_archivo, es_portada) VALUES (?, 'imagen', ?, TRUE)");
        $stmtMedia->execute([$nuevoId, $urlPortada]);
        $pdo->commit();

        header("Location: ../panel-provedor.php?msg=creado");
    } else {
        $stmt = $pdo->prepare("UPDATE Servicios SET id_producto=?, titulo=?, descripcion=?, precio=? WHERE id_servicio=? AND id_cliente=?");
        $stmt->execute([$idProducto, $titulo, $descripcion, $precio, $idServicio, $idCliente]);

        if ($rutaArchivo) {
            $stmtMedia = $pdo->prepare("UPDATE Multimedia SET url_archivo=? WHERE id_servicio=? AND es_portada=TRUE");
            $stmtMedia->execute([$rutaArchivo, $idServicio]);
        }
        header("Location: ../panel-provedor.php?msg=editado");
    }
    exit();
}

if ($accion === 'borrar' && isset($_GET['id'])) {
    $idServicio = intval($_GET['id']);

    $stmtImg = $pdo->prepare("
        SELECT m.url_archivo FROM Multimedia m
        INNER JOIN Servicios s ON m.id_servicio = s.id_servicio
        WHERE s.id_servicio = ? AND s.id_cliente = ?
    ");
    $stmtImg->execute([$idServicio, $idCliente]);
    $archivos = $stmtImg->fetchAll();

    foreach ($archivos as $arc) {
        if (strpos($arc['url_archivo'], 'uploads/') === 0 && file_exists('../' . $arc['url_archivo'])) {
            unlink('../' . $arc['url_archivo']);
        }
    }

    $stmtDel = $pdo->prepare("DELETE FROM Servicios WHERE id_servicio = ? AND id_cliente = ?");
    $stmtDel->execute([$idServicio, $idCliente]);

    header("Location: ../panel-provedor.php?msg=borrado");
    exit();
}
?>