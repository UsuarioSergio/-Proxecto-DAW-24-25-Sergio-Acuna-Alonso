<?php session_start(); ?>
<!DOCTYPE html>
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar SesiÃ³n - Arosa Vodas</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-header">
            <a href="index.php" class="logo">ðŸ’ Arosa Vodas</a>
            <h2>Benvido de novo</h2>
            <p>Accede ao teu perfil ou panel de xestiÃ³n</p>
        </div>

        <?php if (isset($_GET['rexistro']) && $_GET['rexistro'] === 'ok'): ?>
            <div style="background:#f0fff4; color:#22543d; padding:12px; border-radius:8px; margin-bottom:15px; font-size:0.9rem;">
                âœ… Conta creada correctamente. Xa podes iniciar sesiÃ³n.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['erro'])): ?>
            <div style="background:#fff5f5; color:#c53030; padding:12px; border-radius:8px; margin-bottom:15px; font-size:0.9rem;">
                âš ï¸ Revisa os teus datos de acceso e tÃ©ntao de novo.
            </div>
        <?php endif; ?>

        <form action="acciones/procesar_login.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Correo electrÃ³nico</label>
                <input type="email" id="email" name="email" placeholder="exemplo@correo.com" required>
            </div>

            <div class="form-group">
                <label for="telefono">TelÃ©fono de contacto</label>
                <input type="tel" id="telefono" name="telefono" placeholder="+34 600 000 000" required>
            </div>

            <div class="form-group">
                <label for="password">Contrasinal</label>
                <input type="password" id="password" name="password" placeholder="â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢" required>
            </div>

            <button type="submit" class="btn-primary btn-large btn-full">Iniciar SesiÃ³n</button>
        </form>

        <div class="auth-footer">
            <p>AÃ­nda non tes conta? <a href="rexistro.php">RexÃ­strate aquÃ­</a></p>
        </div>
    </div>
</body>
</html>