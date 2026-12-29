<?php

session_cache_limiter('nocache');
header('Expires: ' . gmdate('r', 0));
header('Content-Type: application/json; charset=UTF-8');

$respond = static function ($response, $message, $empty = null, $status = 200) {
    http_response_code($status);
    $payload = array(
        'response' => $response,
        'message' => $message,
    );

    if ($empty !== null) {
        $payload['empty'] = $empty;
    }

    echo json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    $respond('error', 'Only POST requests are accepted.', null, 405);
}

$to = 'trendytheme.net@gmail.com';
$emailTemplate = 'simple.html';

$nameInput = trim((string) ($_POST['name'] ?? ''));
$emailInput = trim((string) ($_POST['email'] ?? ''));
$subjectInput = trim((string) ($_POST['subject'] ?? ''));
$phoneInput = trim((string) ($_POST['phone'] ?? ''));
$messageInput = trim((string) ($_POST['message'] ?? ''));

if ($nameInput === '') {
    $respond('error', '<strong>Error!</strong>&nbsp; Name is empty.', 'name', 422);
}

if ($emailInput === '') {
    $respond('error', '<strong>Error!</strong>&nbsp; Email is empty.', 'email', 422);
}

$email = filter_var($emailInput, FILTER_VALIDATE_EMAIL);
if ($email === false) {
    $respond('error', '<strong>Error!</strong>&nbsp; Enter a valid email address.', 'email', 422);
}

if ($messageInput === '') {
    $respond('error', '<strong>Error!</strong>&nbsp; Message body is empty.', 'message', 422);
}

// Keep untrusted form values out of mail headers and escape template HTML.
$subjectHeader = preg_replace('/[\\r\\n]+/', ' ', strip_tags($subjectInput));
$subjectHeader = trim($subjectHeader);
if ($subjectHeader === '') {
    $subjectHeader = 'Website contact form';
}

$escapeHtml = static function ($value) {
    return htmlspecialchars(strip_tags($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$templateTags = array(
    '{{subject}}' => $escapeHtml($subjectHeader),
    '{{email}}' => $escapeHtml($email),
    '{{message}}' => nl2br($escapeHtml($messageInput)),
    '{{name}}' => $escapeHtml($nameInput),
    '{{phone}}' => $escapeHtml($phoneInput),
);

$templatePath = __DIR__ . '/email-templates/' . $emailTemplate;
if (!is_readable($templatePath)) {
    $respond('error', '<strong>Error!</strong>&nbsp; The email template is unavailable.', null, 500);
}

$templateContents = file_get_contents($templatePath);
if ($templateContents === false) {
    $respond('error', '<strong>Error!</strong>&nbsp; The email template could not be loaded.', null, 500);
}

$contents = strtr($templateContents, $templateTags);
$headers = "Reply-To: {$email}\\r\\n";
$headers .= "MIME-Version: 1.0\\r\\n";
$headers .= "Content-Type: text/html; charset=UTF-8\\r\\n";

if (mail($to, $subjectHeader, $contents, $headers)) {
    $respond('success', '<strong>Thank You!</strong>&nbsp; Your email has been delivered.');
}

$respond('error', '<strong>Error!</strong>&nbsp; Cannot send mail.', null, 500);
