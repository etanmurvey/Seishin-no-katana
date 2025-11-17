<?php
require 'config.php';
header('Content-Type: application/json');
$raw = file_get_contents('php://input');
$data = json_decode($raw,true);
if(!$data) $data = $_POST;

if(isset($data['file']) && empty($data['session_id'])){
  $file = basename(urldecode($data['file']));
  $path = PDF_DIR.'/'.$file;
  if(!file_exists($path)){ echo json_encode(['error'=>'Fichier introuvable']); exit; }
  echo json_encode(['url'=> create_token_url($file)]);
  exit;
}

if(empty($data['session_id'])){ echo json_encode(['error'=>'session_id manquant']); exit; }
$session_id = $data['session_id'];

$ch = curl_init('https://api.stripe.com/v1/checkout/sessions/' . urlencode($session_id));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, STRIPE_SECRET . ':');
$response = curl_exec($ch);
if(curl_errno($ch)){ echo json_encode(['error'=>'Erreur cURL: '.curl_error($ch)]); exit; }
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$resp = json_decode($response,true);
if($httpcode !== 200){ echo json_encode(['error'=>'Impossible de récupérer la session','detail'=>$resp]); exit; }

if(isset($resp['payment_status']) && $resp['payment_status'] === 'paid'){
  $file = isset($resp['metadata']['file']) ? basename($resp['metadata']['file']) : null;
  if(!$file){ echo json_encode(['error'=>'Fichier non présent dans metadata']); exit; }
  $path = PDF_DIR . '/' . $file;
  if(!file_exists($path)){ echo json_encode(['error'=>'Fichier introuvable']); exit; }
  echo json_encode(['url' => create_token_url($file)]);
  exit;
}else{
  echo json_encode(['error'=>'Paiement non confirmé','detail'=>$resp]);
  exit;
}

function create_token_url($filename){
  $expires = time()+3600;
  $payload = $filename . '|' . $expires;
  $sig = hash_hmac('sha256', $payload, SECRET_KEY);
  $token = base64_encode($payload . '|' . $sig);
  return BASE_URL . '/download.php?f=' . urlencode($filename) . '&t=' . urlencode($token);
}
