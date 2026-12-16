<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se hai unha sesión activa a rediriximos
if (isset($_SESSION['actor_id'], $_SESSION['actor_rol'])) {
    if ($_SESSION['actor_rol'] === 'cliente') {
        header('Location: panel-provedor.php');
        exit();
    }
    header('Location: provedores.php');
    exit();
}

$erro = $_GET['erro'] ?? '';
$rexistroOk = isset($_GET['rexistro']) && $_GET['rexistro'] === 'ok';

$mensaxesErro = [
    'credenciais_invalidas' => 'O correo, o teléfono ou o contrasinal non son correctos.',
    'acceso_denegado' => 'Debes iniciar sesión para acceder a esa sección.',
];
?>
<!DOCTYPE html>
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Arosa Vodas</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

    <main class="auth-container">
        <div class="auth-header">
            <a href="index.php" class="logo">Arosa Vodas</a>
            <h1 style="margin-top: 12px; font-size: 1.8rem;">Iniciar sesión</h1>
            <p>Accede á túa conta de parella ou provedor en Arosa Vodas.</p>
        </div>

        <?php if ($rexistroOk): ?>
            <div style="background-color: #f0fff4; color: #276749; border: 1px solid #c6f6d5; padding: 12px 14px; border-radius: var(--radius); margin-bottom: 18px; font-size: 0.9rem;">
                Conta creada correctamente! Xa podes iniciar sesión cos teus datos.
            </div>
        <?php endif; ?>

        <?php if ($erro !== '' && isset($mensaxesErro[$erro])): ?>
            <div style="background-color: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; padding: 12px 14px; border-radius: var(--radius); margin-bottom: 18px; font-size: 0.9rem;">
                <?= htmlspecialchars($mensaxesErro[$erro], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="acciones/procesar_login.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="exemplo@correo.com" required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" placeholder="600 600 600" required autocomplete="tel">
            </div>

            <div class="form-group">
                <label for="password">Contrasinal</label>
                <input type="password" id="password" name="password" placeholder="O contrasinal" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn-primary btn-full">Entrar</button>
        </form>

        <div class="auth-footer">
            <p>Aínda non tes conta? <a href="rexistro.php">Rexístrate aquí</a></p>
            <p style="margin-top: 10px;"><a href="index.php" style="color: var(--text-muted); font-weight: 500;">← Volver ao inicio</a></p>
        </div>
    </main>

</body>
</html>
