<?php

header("Content-Type: application/json");

require_once "../backend/config/db.php";
require_once "../backend/controllers/UserController.php";

$controller = new UserController($conn);

$method =$_SERVER['REQUEST_METHOD'];

if (method === "GET") {
    $result = $controller->index();
    $data =[];

    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if (method === "POST") {
    $input = json_decode(file_get_contents("php://input"), true);
    $controller->store($input);
    echo json_encode(["message" => "Utilisateur ajouté"]);
}
if (method === "DELETE") {
    $id = $_GET['id'];
    $controller->destroy($id);
    echo json_encode(["message" => "Utilisateur supprimé"]);
}
?>