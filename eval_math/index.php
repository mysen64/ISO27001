<?php
namespace Tramasec\Util\EvalMath;
require_once 'vendor/autoload.php';
$m = new EvalMath;

@$m->evaluate('f(x,y,z) = x^4-sqrt(y)*z');
echo $result=$m->evaluate('f(2,4,3)');

?>
