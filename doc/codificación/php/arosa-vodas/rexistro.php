<!DOCTYPE html>
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rexistro - Arosa Vodas</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-container auth-container-wide">
        <div class="auth-header">
            <a href="index.php" class="logo">Arosa Vodas</a>
            <h2>Crea a túa conta</h2>
            <p>Rexístrate como parella ou como provedor de servizos</p>
        </div>

        <form action="acciones/procesar_rexistro.php" method="POST" class="auth-form">
            <div class="form-group">
                <label>Quero rexistrarme como:</label>
                <div class="radio-selector">
                    <label class="radio-card">
                        <input type="radio" name="user_type" value="parella" checked onclick="toggleRoleFields('parella')">
                        <span>Parella / Usuario</span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="user_type" value="provedor" onclick="toggleRoleFields('provedor')">
                        <span>Cliente (Provedor)</span>
                    </label>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nombre">Nome completo / Nome Comercial</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Nome ou Empresa" required>
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="contacto@empresa.com" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="telefono">TelÃ©fono de contacto</label>
                    <input type="tel" id="telefono" name="telefono" placeholder="+34 600 000 000" required>
                </div>

                <div class="form-group" id="couple-fields">
                    <label for="fecha_voda">Data na que vos casades ðŸ’</label>
                    <input type="date" id="fecha_voda" name="fecha_voda">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Contrasinal</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmar contrasinal</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
                </div>
            </div>

            <div id="subscription-section" class="subscription-wrapper" style="display: none;">
                <h3>Contratar un tipo de subscrición</h3>
                <div class="plans-grid">
                    <label class="plan-card">
                        <input type="radio" name="plan" value="basico" checked>
                        <div>
                            <strong>Plan Básico</strong><br>
                            <span style="color:var(--primary); font-weight:bold;">0€ / mes</span><br>
                            <small style="color:var(--text-muted);">Ata 5 fotos e 1 vídeo</small>
                        </div>
                    </label>

                    <label class="plan-card">
                        <input type="radio" name="plan" value="pro">
                        <div>
                            <strong>Plan Profesional</strong><br>
                            <span style="color:var(--primary); font-weight:bold;">19.99€ / mes</span><br>
                            <small style="color:var(--text-muted);">Ata 20 fotos e destacado</small>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-primary btn-large btn-full">Completar Rexistro</button>
        </form>

        <div class="auth-footer">
            <p>Xa tes conta? <a href="login.php">Inicia sesión</a></p>
        </div>
    </div>

    <script>
        function toggleRoleFields(role) {
            const isProvider = role === 'provedor';
            document.getElementById('subscription-section').style.display = isProvider ? 'block' : 'none';
            document.getElementById('couple-fields').style.display = isProvider ? 'none' : 'block';
        }
    </script>
</body>
</html>