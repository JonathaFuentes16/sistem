<?php

// Mostrar errores mientras desarrollamos el sistema
ini_set("display_errors", "1");
ini_set("display_startup_errors", "1");
error_reporting(E_ALL);

// Obtener controlador y acción
$nombreController = $_GET["controller"] ?? "login";
$action = $_GET["action"] ?? "index";

// Evitar caracteres no permitidos
$nombreController = preg_replace(
    "/[^a-zA-Z0-9_]/",
    "",
    $nombreController
);

$action = preg_replace(
    "/[^a-zA-Z0-9_]/",
    "",
    $action
);

// Convertir "inicio" en "InicioController"
$claseController = ucfirst($nombreController)
    . "Controller";
// Ruta absoluta del controlador
$rutaController = __DIR__
    . "/controllers/"
    . $claseController
    . ".php";

// Verificar que exista el archivo
if (!file_exists($rutaController)) {
    die(
        "Error: no existe el controlador: "
        . htmlspecialchars($rutaController)
    );
}

require_once $rutaController;

// Verificar que exista la clase
if (!class_exists($claseController)) {
    die(
        "Error: no existe la clase "
        . htmlspecialchars($claseController)
    );
}

// Crear el controlador
$controller = new $claseController();

// Verificar que exista la acción
if (!method_exists($controller, $action)) {
    die(
        "Error: no existe la acción "
        . htmlspecialchars($action)
        . " en "
        . htmlspecialchars($claseController)
    );
}

// Ejecutar la acción
$controller->$action();