<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/core.php';
include_once '../config/database.php';
include_once '../objects/product.php';

$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$productLdbt = new ProductLdbt($dbLdbt);

$keywordsLdbt = isset($_GET["s"]) ? $_GET["s"] : "";
$stmtLdbt = $productLdbt->searchLdbt($keywordsLdbt);
$numLdbt = $stmtLdbt->rowCount();

if($numLdbt > 0){
    $products_arrLdbt = array();
    $products_arrLdbt["records"] = array();
    
    while ($rowLdbt = $stmtLdbt->fetch(PDO::FETCH_ASSOC)){
        extract($rowLdbt);
        $product_itemLdbt = array(
            "id" => $id,
            "name" => $name,
            "description" => html_entity_decode($description),
            "price" => $price,
            "category_id" => $category_id,
            "category_name" => $category_name
        );
        array_push($products_arrLdbt["records"], $product_itemLdbt);
    }
    
    http_response_code(200);
    echo json_encode($products_arrLdbt);
}
else{
    http_response_code(404);
    echo json_encode(array("message" => "No products found."));
}
?>