<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/db.php';

$esAjax = (isset($_POST['ajax']) && $_POST['ajax'] === '1')
    || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

$responder = function (bool $ok, string $mensaje, array $extra = [], int $status = 200) use ($esAjax) {
    if ($esAjax) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_merge(['ok' => $ok, 'mensaje' => $mensaje], $extra));
        exit;
    }
    $idSrv = (int) ($_POST['id_servicio'] ?? 0);
    header("Location: ../detalle-servicio.php?id=" . $idSrv);
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $responder(false, 'Método non permitido.', [], 405);
}

if (!isset($_SESSION['actor_id'], $_SESSION['actor_rol']) || $_SESSION['actor_rol'] !== 'usuario') {
    $responder(false, 'Só as parellas con sesión iniciada poden publicar reseñas.', [], 403);
}

$idServicio = (int) ($_POST['id_servicio'] ?? 0);
$idUsuario  = (int) $_SESSION['actor_id'];
$puntuacion = (int) ($_POST['puntuacion'] ?? 5);
$comentario = trim($_POST['comentario'] ?? '');

if ($idServicio <= 0 || $puntuacion < 1 || $puntuacion > 5 || $comentario === '') {
    $responder(false, 'Completa a puntuación e o comentario.', [], 400);
}

$stmt = $pdo->prepare("
    INSERT INTO Resenas (id_servicio, id_usuario, puntuacion, comentario, fecha)
    VALUES (?, ?, ?, ?, NOW())
");
$stmt->execute([$idServicio, $idUsuario, $puntuacion, $comentario]);

$responder(true, 'Reseña publicada correctamente.', [
    'resena' => [
        'nombre' => $_SESSION['actor_nombre'] ?? 'Parella',
        'puntuacion' => $puntuacion,
        'comentario' => $comentario
    ]
]);