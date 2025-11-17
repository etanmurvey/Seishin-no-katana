<?php
require 'config.php';
$payload = @file_get_contents('php://input');
file_put_contents(__DIR__.'/stripe-webhook.log', date('c').' - webhook: '. $payload . "\n\n", FILE_APPEND);
http_response_code(200);
?>