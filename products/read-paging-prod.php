<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/core.php';
include_once '../shared/utilities.php';
include_once '../config/database.php';
include_once '../objects/product.php';

$utilitiesLdbt = new UtilitiesLdbt();
$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$productLdbt = new ProductLdbt($dbLdbt);

$stmtLdbt = $productLdbt->readPagingLdbt($from_record_numLdbt, $records_per_pageLdbt);
$numLdbt = $stmtLdbt->rowCount();

if($numLdbt > 0){
    $products_arrLdbt = array();
    $products_arrLdbt["records"] = array();
    $products_arrLdbt["paging"] = array();
    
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
    
    $total_rowsLdbt = $productLdbt->countLdbt();
    $page_urlLdbt = "{$home_urlLdbt}products/read-paging-prod.php?";
    $pagingLdbt = $utilitiesLdbt->getPagingLdbt($pageLdbt, $total_rowsLdbt, $records_per_pageLdbt, $page_urlLdbt);
    $products_arrLdbt["paging"] = $pagingLdbt;
    
    http_response_code(200);
    echo json_encode($products_arrLdbt);
}
else{
    http_response_code(404);
    echo json_encode(array("message" => "No products found."));
}
?>