<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/stripe.php';
require_once __DIR__ . '/../includes/auth_check.php';
requerirCliente();

$sessionId = trim($_GET['session_id'] ?? '');
$idTipo    = (int) ($_GET['id_tipo'] ?? 2);
$idCliente = (int) $_SESSION['actor_id'];

if ($sessionId === '') {
    header('Location: ../panel-provedor.php?erro=sesion_stripe_invalida');
    exit;
}

// Verificamos o estado real do pagamento na API de Stripe
$ch = curl_init('https://api.stripe.com/v1/checkout/sessions/' . urlencode($sessionId));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD        => STRIPE_SECRET_KEY . ':',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$session = json_decode((string) $response, true);

if (
    $httpCode !== 200
    || ($session['payment_status'] ?? '') !== 'paid'
    || (int) ($session['client_reference_id'] ?? 0) !== $idCliente
) {
    header('Location: ../panel-provedor.php?erro=pago_non_confirmado');
    exit;
}

// Cancelamos calquera subscrición previa e activamos o novo plan por 1 mes
$pdo->beginTransaction();
try {
    $stmtCancel = $pdo->prepare("UPDATE Suscripcion SET estado = 'cancelada' WHERE id_cliente = ? AND estado = 'activa'");
    $stmtCancel->execute([$idCliente]);

    $stmtInsert = $pdo->prepare("
        INSERT INTO Suscripcion (id_cliente, id_tipo, fecha_inicio, fecha_fin, estado)
        VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 MONTH), 'activa')
    ");
    $stmtInsert->execute([$idCliente, $idTipo]);

    $pdo->commit();
    header('Location: ../panel-provedor.php?ok=plan_actualizado');
    exit;
} catch (Throwable $e) {
    $pdo->rollBack();
    header('Location: ../panel-provedor.php?erro=bd_suscripcion');
    exit;
}