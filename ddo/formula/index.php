<?php
require_once 'vendor/autoload.php';
$parser = new \socialist\formula\Formula('2 + 3*p [ price * ] + 25 - 26');
$parser->setVariable('p', 2.65);
echo $parser->calculate(); // 8.95
