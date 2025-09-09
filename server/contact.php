<?php
// Simple server-side handler: stores submissions in CSV (no email sending).
// Place this on a PHP-enabled server. Ensure 'server' folder is writable.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $honeypot = $_POST['website'] ?? '';
  if (!empty($honeypot)) { http_response_code(400); die('Bot detected.'); }

  $name = strip_tags($_POST['name'] ?? '');
  $email = strip_tags($_POST['email'] ?? '');
  $phone = strip_tags($_POST['phone'] ?? '');
  $program = strip_tags($_POST['program'] ?? '');
  $message = strip_tags($_POST['message'] ?? '');
  $time = date('c');

  if (!$name || !$email) { http_response_code(400); die('Ime i e-mail su obavezni.'); }

  $row = [$time, $name, $email, $phone, $program, $message];
  $file = __DIR__ . '/submissions.csv';
  $fp = fopen($file, 'a');
  if ($fp) {
    fputcsv($fp, $row);
    fclose($fp);
  }

  echo '<!doctype html><html lang="hr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Hvala!</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-dark text-light"><div class="container py-5"><div class="card bg-black border border-secondary p-5"><h1>Hvala na prijavi!</h1><p>Javit ćemo ti se uskoro. Vrati se na <a href="../index.html">naslovnicu</a>.</p></div></div></body></html>';
  exit;
}
// If accessed via GET
header('Location: ../kontakt.html');
