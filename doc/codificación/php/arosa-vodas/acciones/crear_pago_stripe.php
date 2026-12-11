<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/stripe.php';
require_once __DIR__ . '/../includes/auth_check.php';
requerirCliente();

$idCliente = (int) $_SESSION['actor_id'];
$idTipo    = (int) ($_POST['id_tipo'] ?? $_GET['id_tipo'] ?? 2);

// Buscamos os datos do plan na base de datos
$stmt = $pdo->prepare("SELECT * FROM TipoSuscripcion WHERE id_tipo = ?");
$stmt->execute([$idTipo]);
$plan = $stmt->fetch();

if (!$plan || (float) $plan['precio_mensual'] <= 0) {
    header('Location: ../panel-provedor.php?erro=plan_non_valido');
    exit;
}

// Importe en céntimos (19.99 -> 1999)
$amountCents = (int) round(((float) $plan['precio_mensual']) * 100);

$postFields = http_build_query([
    'mode' => 'payment',
    'success_url' => APP_BASE_URL . '/acciones/pago_stripe_exito.php?session_id={CHECKOUT_SESSION_ID}&id_tipo=' . $idTipo,
    'cancel_url'  => APP_BASE_URL . '/panel-provedor.php?erro=pago_cancelado',
    'client_reference_id' => $idCliente,
    'line_items[0][price_data][currency]' => 'eur',
    'line_items[0][price_data][product_data][name]' => 'Arosa Vodas - ' . $plan['nombre_plan'],
    'line_items[0][price_data][product_data][description]' => 'Subscrición mensual (' . $plan['max_fotos'] . ' fotos, ' . $plan['max_videos'] . ' vídeos)',
    'line_items[0][price_data][unit_amount]' => $amountCents,
    'line_items[0][quantity]' => 1,
]);

$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $postFields,
    CURLOPT_USERPWD        => STRIPE_SECRET_KEY . ':',
    CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode((string) $response, true);

if ($httpCode !== 200 || empty($data['url'])) {
    header('Location: ../panel-provedor.php?erro=stripe_api');
    exit;
}

header('Location: ' . $data['url']);
exit;