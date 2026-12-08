<?php
require __DIR__ . "/vendor/autoload.php";
use Controller\BancoController;
use View\BancoView;

$vista = new BancoView();
$controller = new BancoController($vista);

echo $controller->mostrarBanco();
