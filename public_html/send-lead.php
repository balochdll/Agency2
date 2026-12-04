<?php
/**
 * Receives the booking form.
 *
 *  1. Checks the fields.
 *  2. Emails them to the address in includes/config.php.
 *  3. Answers the page, which then shows the Calendly calendar in place of the form.
 *
 * Visitors with scripts switched off are sent straight to Calendly after step 2.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/mailer.php';

$isFetch = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

/** Reply to the page (script) or move the visitor on (no script). */
function keach_reply(bool $isFetch, array $json, string $redirect, int $status = 200): void
{
    if ($isFetch) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($json);
    } else {
        header('Location: ' . $redirect, true, 303);
    }
    exit;
}

/** One line of text: trimmed, no line breaks, limited length. */
function keach_field(string $name, int $max): string
{
    $value = $_POST[$name] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value) ?? '';
    return mb_substr(trim($value), 0, $max);
}

/** Several lines of text: trimmed, other control characters removed, limited length. */
function keach_text_field(string $name, int $max): string
{
    $value = $_POST[$name] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace('/[\x00-\x09\x0B-\x1F\x7F]+/u', ' ', $value) ?? '';
    $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? '';
    return mb_substr(trim($value), 0, $max);
}

/** The page the visitor came from, as a path on this site only. */
function keach_back_path(): string
{
    $ref  = $_SERVER['HTTP_REFERER'] ?? '';
    $path = is_string($ref) ? (string) parse_url($ref, PHP_URL_PATH) : '';
    return preg_match('#^/[A-Za-z0-9/_-]*$#', $path) ? $path : '/contact-us/';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: /contact-us/', true, 303);
    exit;
}

$lead = [
    'name'     => keach_field('name', 120),
    'business' => keach_field('business', 160),
    'email'    => keach_field('email', 200),
    'phone'    => keach_field('phone', 40),
    'website'  => keach_field('website', 200),
    'goal'     => keach_field('goal', 60),
    'message'  => keach_text_field('message', 2000),   // only the contact page has this box
    'page'     => keach_field('page', 300),
];
if ($lead['page'] === '') {
    $lead['page'] = KEACH_SITE_URL . keach_back_path();
}

$calendly = KEACH_CALENDLY . (str_contains(KEACH_CALENDLY, '?') ? '&' : '?')
    . http_build_query(['name' => $lead['name'], 'email' => $lead['email']]);

// ---- Spam checks: a hidden field people never see, and a form sent faster than a person can type
$trap    = isset($_POST['company_site']) && $_POST['company_site'] !== '';
$started = (int) ($_POST['ts'] ?? 0);
$tooFast = $started > 0 && (time() - $started) < 3;
if ($trap || $tooFast) {
    // Answer as if it worked, so the sender learns nothing. No email is sent.
    keach_reply($isFetch, ['ok' => true], KEACH_THANKS_PATH);
}

// ---- Check the fields
$goals = ['Booked appointments', 'Phone calls', 'Online orders', 'Walk-in customers', 'Not sure yet'];
$bad   = [];
if (mb_strlen($lead['name']) < 2) {
    $bad[] = 'name';
}
if (mb_strlen($lead['business']) < 2) {
    $bad[] = 'business';
}
if (!filter_var($lead['email'], FILTER_VALIDATE_EMAIL)) {
    $bad[] = 'email';
}
if (strlen(preg_replace('/\D/', '', $lead['phone']) ?? '') < 7) {
    $bad[] = 'phone';
}
if (!in_array($lead['goal'], $goals, true)) {
    $lead['goal'] = 'Not sure yet';
}
if ($bad) {
    keach_reply($isFetch, ['ok' => false, 'fields' => $bad], keach_back_path() . '?form=error#book', 422);
}

// ---- Send the email. If it fails, keep the details in a private file so nothing is lost.
$sent = keach_send_lead($lead);
if (!$sent) {
    keach_store_unsent($lead);
}

// The visitor moves on to the calendar either way: a booking should never be blocked by an email problem.
keach_reply($isFetch, ['ok' => true, 'emailed' => $sent], $calendly);
