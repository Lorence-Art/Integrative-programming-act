<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../objects/product.php';

$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$productLdbt = new ProductLdbt($dbLdbt);

$dataLdbt = json_decode(file_get_contents("php://input"));
$productLdbt->idLdbt = $dataLdbt->id;

if($productLdbt->deleteLdbt()){
    http_response_code(200);
    echo json_encode(array("message" => "Product was deleted."));
}
else{
    http_response_code(503);
    echo json_encode(array("message" => "Unable to delete product."));
}
?>