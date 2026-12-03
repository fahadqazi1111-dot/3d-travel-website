<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Enquiry API (JSON endpoint)
 *  POSTed by the enquiry form (assets/js/main.js contract):
 *    body  {name,email,phone,originCity,destination,travelMonth,
 *           travelers,tripType,message,csrf_token}
 *    reply {ok:true,id}  |  {ok:false,error,fieldErrors?}
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once dirname(__DIR__) . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php'; // session starts inside
require_once ROOT_PATH . '/includes/content.php';   // trip_type_options() lives here

header('Content-Type: application/json; charset=utf-8');

/** Emit a JSON payload and stop. */
function enquiry_json_out(array $payload, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

/* ---------- method guard: POST only ---------- */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    enquiry_json_out(['ok' => false, 'error' => 'Method not allowed. Use POST.'], 405);
}

/* ---------- read the JSON body (form-data fallback) ---------- */
$raw  = file_get_contents('php://input');
$body = json_decode((string) $raw, true);
if (!is_array($body)) {
    $body = $_POST;
}

/* ---------- CSRF ---------- */
$sessionToken = (string) ($_SESSION['csrf_token'] ?? '');
$sentToken    = is_string($body['csrf_token'] ?? null) ? $body['csrf_token'] : '';
if ($sessionToken === '' || $sentToken === '' || !hash_equals($sessionToken, $sentToken)) {
    enquiry_json_out(['ok' => false, 'error' => 'Session expired, page ko refresh karke dobara try karein.']);
}

/* ---------- gather + trim (mirrors the client-side zod schema) ---------- */
$fieldErrors = [];
$fail = function (string $field, string $msg) use (&$fieldErrors): void {
    if (!isset($fieldErrors[$field])) {
        $fieldErrors[$field] = $msg;
    }
};

$name         = trim((string) ($body['name'] ?? ''));
$email        = trim((string) ($body['email'] ?? ''));
$phone        = trim((string) ($body['phone'] ?? ''));
$originCity   = trim((string) ($body['originCity'] ?? ''));
$destination  = trim((string) ($body['destination'] ?? ''));
$travelMonth  = trim((string) ($body['travelMonth'] ?? ''));
$travelersRaw = $body['travelers'] ?? null;
$tripType     = strtoupper(trim((string) ($body['tripType'] ?? 'LEISURE')));
$message      = trim((string) ($body['message'] ?? ''));

/* name — required, 2..120 */
if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    $fail('name', 'Please share your full name');
}

/* email — required, valid, <=200 */
$EMAIL_RE = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/';
if ($email === '' || mb_strlen($email) > 200 || !preg_match($EMAIL_RE, $email)) {
    $fail('email', 'Please enter a valid email address');
}

/* phone — optional, 7..20 when given */
if ($phone !== '' && (mb_strlen($phone) < 7 || mb_strlen($phone) > 20)) {
    $fail('phone', 'Please enter a valid WhatsApp number');
}

/* origin city / destination — optional, <=80 */
if (mb_strlen($originCity) > 80) {
    $fail('originCity', 'Origin city is too long');
}
if (mb_strlen($destination) > 80) {
    $fail('destination', 'Destination is too long');
}

/* travel month — optional, <=20 */
if (mb_strlen($travelMonth) > 20) {
    $fail('travelMonth', 'Travel month is too long');
}

/* travelers — optional int 1..200 */
$travelers = null;
if (is_string($travelersRaw)) {
    $travelersRaw = trim($travelersRaw);
}
if ($travelersRaw !== null && $travelersRaw !== '') {
    if (!is_scalar($travelersRaw) || !ctype_digit((string) $travelersRaw) || (int) $travelersRaw < 1 || (int) $travelersRaw > 200) {
        $fail('travelers', 'Travelers must be between 1 and 200');
    } else {
        $travelers = (int) $travelersRaw;
    }
}

/* trip type — one of the published options, LEISURE default */
if ($tripType === '') {
    $tripType = 'LEISURE';
}
if (!array_key_exists($tripType, trip_type_options())) {
    $fail('tripType', 'Please choose a valid trip type');
}

/* message — optional, <=2000 */
if (mb_strlen($message) > 2000) {
    $fail('message', 'Message is too long — keep it under 2000 characters');
}

if ($fieldErrors) {
    enquiry_json_out(['ok' => false, 'error' => 'Please check the highlighted fields.', 'fieldErrors' => $fieldErrors]);
}

/* ---------- persist ---------- */
try {
    $id = qinsert('enquiries', [
        'name'         => $name,
        'email'        => $email,
        'phone'        => $phone,
        'origin_city'  => $originCity,
        'destination'  => $destination,
        'travel_month' => $travelMonth,
        'travelers'    => $travelers,
        'trip_type'    => $tripType,
        'message'      => $message,
        'status'       => 'new',
        'created_at'   => date('Y-m-d H:i:s'),
    ]);

    try {
        notify_email('New enquiry — ' . $name, "New enquiry received\n\n"
            . "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n"
            . "Origin city: {$originCity}\nDestination: {$destination}\n"
            . "Travel month: {$travelMonth}\nTravelers: " . ($travelers ?? '—') . "\n"
            . "Trip type: {$tripType}\n\nMessage:\n{$message}");
    } catch (Throwable $ignored) {
        // notification is best-effort only
    }

    enquiry_json_out(['ok' => true, 'id' => $id]);
} catch (Throwable $ex) {
    enquiry_json_out(['ok' => false, 'error' => 'Something went wrong on our side. Please try WhatsApp instead.']);
}
