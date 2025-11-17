<?php
require 'config.php';
$f = isset($_GET['f']) ? basename($_GET['f']) : '';
$t = isset($_GET['t']) ? $_GET['t'] : '';
if(!$f || !$t){ http_response_code(400); echo 'Invalid'; exit; }
$decoded = base64_decode($t);
if(!$decoded){ http_response_code(403); echo 'Invalid token'; exit; }
$parts = explode('|',$decoded);
if(count($parts) !== 3){ http_response_code(403); echo 'Token invalide'; exit; }
list($fname,$exp,$sig) = $parts;
if($fname !== $f){ http_response_code(403); echo 'Bad token'; exit; }
if(time() > intval($exp)){ http_response_code(403); echo 'Token expiré'; exit; }
$check = hash_hmac('sha256', $fname . '|' . $exp, SECRET_KEY);
if(!hash_equals($check,$sig)){ http_response_code(403); echo 'Signature invalide'; exit; }
$path = PDF_DIR . '/' . $f;
if(!file_exists($path)){ http_response_code(404); echo 'Fichier introuvable'; exit; }
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $f . '"');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
?>