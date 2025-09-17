<?php
// Kontakt — prosty skrypt PHP wysyłający maila. Uwaga: wymaga hostingu z obsługą PHP.
// 1) Zmień wartość $recipient na swój adres e-mail.
// 2) Jeśli serwer nie wysyła maili przez mail(), skonfiguruj SMTP (np. PHPMailer) i wpisz dane.

$recipient = 'you@yourdomain.com'; // <-- ZAMIEŃ NA SWÓJ ADRES EMAIL

function safe($v){ return trim(strip_tags($v)); }
$method = $_SERVER['REQUEST_METHOD'];
if($method !== 'POST') { http_response_code(405); echo 'Method not allowed'; exit; }

$name = isset($_POST['name']) ? safe($_POST['name']) : '';
$email = isset($_POST['email']) ? safe($_POST['email']) : '';
$subject = isset($_POST['subject']) ? safe($_POST['subject']) : 'Wiadomość ze strony';
$message = isset($_POST['message']) ? safe($_POST['message']) : '';
$honeypot = isset($_POST['website']) ? $_POST['website'] : '';

if($honeypot !== '') { http_response_code(200); echo 'OK'; exit; } // spam bot

if(!$name || !$email || !$message) { http_response_code(400); echo 'Wypełnij wszystkie pola.'; exit; }

// sanitize and prepare headers
$subject_mail = "[Kontakt] " . mb_substr($subject,0,120);
$body = "Imię: $name
Email: $email

Wiadomość:
$message
";
$headers = "From: no-reply@" . ($_SERVER['SERVER_NAME'] ?? 'example.com') . "
";
$headers .= "Reply-To: $email
";
$headers .= "MIME-Version: 1.0
";
$headers .= "Content-Type: text/plain; charset=UTF-8
";

$sent = mail($recipient, $subject_mail, $body, $headers);

if($sent){
  // if request is AJAX, return JSON
  if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'){
    header('Content-Type: application/json'); echo json_encode(['ok'=>true]);
    exit;
  }
  // redirect to thank you page or show message
  header('Location: contact-thankyou.html'); exit;
} else {
  http_response_code(500); echo 'Nie udało się wysłać wiadomości. Skontaktuj się bezpośrednio.'; exit;
}
?>
