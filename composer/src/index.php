<?php

require_once '../vendor/autoload.php';

use App\Model\Persona;

$obj = new Persona('Jauregui', 'Ignacio', '27553295');

echo $obj->getFullName();

