<?php
require 'config.php';
header('Content-Type: application/json');
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if(!$data || empty($data['file'])){ echo json_encode(['error'=>'Paramètre file manquant']); exit; }
$file = basename(urldecode($data['file']));
$path = PDF_DIR . '/' . $file;
if(!file_exists($path)){ echo json_encode(['error'=>'Fichier introuvable']); exit; }

$price = PRICE_EUR;
$payload = http_build_query([
  'mode' => 'payment',
  'payment_method_types[]' => 'card',
  'line_items[0][price_data][currency]' => 'eur',
  'line_items[0][price_data][product_data][name]' => $file,
  'line_items[0][price_data][unit_amount]' => intval($price*100),
  'line_items[0][quantity]' => 1,
  'success_url' => SUCCESS_URL,
  'cancel_url' => CANCEL_URL,
  'metadata[file]' => $file
]);

$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, STRIPE_SECRET . ':');
$response = curl_exec($ch);
if(curl_errno($ch)){ echo json_encode(['error'=>'Erreur cURL: '.curl_error($ch)]); exit; }
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$resp = json_decode($response, true);
if($httpcode !== 200 && $httpcode !== 201){ echo json_encode(['error'=>'Stripe API error','detail'=>$resp]); exit; }
echo json_encode(['sessionId' => $resp['id']]);
