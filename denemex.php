<?php
$data = 'Administrator';
$cipher = 'AES-128-ECB';
$key = "91ec0e569b63909e4dd0438aadc6d4b3623e6eee944caa290b2676a829798b62";

$encoded = openssl_encrypt($data, $cipher, $key);
echo $encoded;
echo "<br>";
$decoded = openssl_decrypt($encoded, $cipher, $key); // çıktı: prototurk.com
echo $decoded;
?>
