<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rol      = $_POST['user_type'] ?? 'parella';
    $nombre   = trim($_POST['nombre']);
    $email    = trim($_POST['email']);
    $telefono = trim($_POST['telefono'] ?? '');
    $pass     = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($pass !== $confirm) {
        header("Location: ../rexistro.php?erro=contrasinais_non_coinciden");
        exit();
    }

    $passHash = password_hash($pass, PASSWORD_DEFAULT);

    try {
        if ($rol === 'parella') {
            $fechaBoda = !empty($_POST['fecha_voda']) ? $_POST['fecha_voda'] : null;
            $stmt = $pdo->prepare("INSERT INTO Usuario (nombre, email, telefono, password, fecha_boda) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $email, $telefono, $passHash, $fechaBoda]);
        } else {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO Cliente (nombre_comercial, email, telefono, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $email, $telefono, $passHash]);
            $idCliente = $pdo->lastInsertId();

            $idTipo = (($_POST['plan'] ?? 'basico') === 'pro') ? 2 : 1;
            $hoy = date('Y-m-d');
            $fin = date('Y-m-d', strtotime('+1 month'));

            $stmtSub = $pdo->prepare("INSERT INTO Suscripcion (id_cliente, id_tipo, fecha_inicio, fecha_fin, estado) VALUES (?, ?, ?, ?, 'activa')");
            $stmtSub->execute([$idCliente, $idTipo, $hoy, $fin]);

            $pdo->commit();
        }

        header("Location: ../login.php?rexistro=ok");
        exit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($e->getCode() == 23000) {
            header("Location: ../rexistro.php?erro=email_duplicado");
        } else {
            die("Erro no rexistro: " . $e->getMessage());
        }
    }
}
?>