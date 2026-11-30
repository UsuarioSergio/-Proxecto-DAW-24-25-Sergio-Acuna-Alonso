<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['actor_rol']) && $_SESSION['actor_rol'] === 'usuario') {
    $idUsuario  = $_SESSION['actor_id'];
    $idServicio = intval($_POST['id_servicio']);
    $puntuacion = intval($_POST['puntuacion']);
    $comentario = trim($_POST['comentario']);

    $stmt = $pdo->prepare("INSERT INTO Resenas (id_usuario, id_servicio, puntuacion, comentario) VALUES (?, ?, ?, ?)");
    $stmt->execute([$idUsuario, $idServicio, $puntuacion, $comentario]);

    header("Location: ../detalle-servicio.php?id=" . $idServicio . "&resena=ok");
    exit();
}
header("Location: ../login.php");
exit();
?>