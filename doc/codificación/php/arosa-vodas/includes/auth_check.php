<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requerirCliente() {
    if (!isset($_SESSION['actor_id']) || $_SESSION['actor_rol'] !== 'cliente') {
        header("Location: login.php?erro=acceso_denegado");
        exit();
    }
}
?>