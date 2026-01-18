<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header('Content-Type: application/json');

include_once '../config/database.php';
include_once '../objects/product.php';

$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$productLdbt = new ProductLdbt($dbLdbt);
$productLdbt->idLdbt = isset($_GET['id']) ? $_GET['id'] : die();

$productLdbt->readOneLdbt();

if($productLdbt->nameLdbt != null){
    $product_arrLdbt = array(
        "id" => $productLdbt->idLdbt,
        "name" => $productLdbt->nameLdbt,
        "description" => $productLdbt->descriptionLdbt,
        "price" => $productLdbt->priceLdbt,
        "category_id" => $productLdbt->category_idLdbt,
        "category_name" => $productLdbt->category_nameLdbt
    );
    
    http_response_code(200);
    echo json_encode($product_arrLdbt);
}
else{
    http_response_code(404);
    echo json_encode(array("message" => "Product does not exist."));
}
?>