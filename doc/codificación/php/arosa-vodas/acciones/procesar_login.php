<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];

    $stmtCli = $pdo->prepare("SELECT id_cliente, nombre_comercial, password FROM Cliente WHERE email = ? AND telefono = ?");
    $stmtCli->execute([$email, $telefono]);
    $cliente = $stmtCli->fetch();

    if ($cliente && password_verify($password, $cliente['password'])) {
        $_SESSION['actor_id']     = $cliente['id_cliente'];
        $_SESSION['actor_nombre'] = $cliente['nombre_comercial'];
        $_SESSION['actor_rol']    = 'cliente';
        header("Location: ../panel-provedor.php");
        exit();
    }

    $stmtUsr = $pdo->prepare("SELECT id_usuario, nombre, password FROM Usuario WHERE email = ? AND telefono = ?");
    $stmtUsr->execute([$email, $telefono]);
    $usuario = $stmtUsr->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['actor_id']     = $usuario['id_usuario'];
        $_SESSION['actor_nombre'] = $usuario['nombre'];
        $_SESSION['actor_rol']    = 'usuario';
        header("Location: ../provedores.php");
        exit();
    }

    header("Location: ../login.php?erro=credenciais_invalidas");
    exit();
}
?>