<?php
require_once 'Producto.php';
header("Content-Type: application/json");

$producto = new Producto();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        echo json_encode($producto->listar());
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if ($producto->crear($data['nombre'], $data['precio'], $data['categoria'], $data['descripcion'])) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error"]);
        }
        break;

    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        if ($producto->eliminar($_DELETE['id'])) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error"]);
        }
        break;

    default:
        echo json_encode(["status" => "unsupported_method"]);
}
?>
