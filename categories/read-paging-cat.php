<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/core.php';
include_once '../shared/utilities.php';
include_once '../config/database.php';
include_once '../objects/category.php';

$utilitiesLdbt = new UtilitiesLdbt();
$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$categoryLdbt = new CategoryLdbt($dbLdbt);

$stmtLdbt = $categoryLdbt->readPagingLdbt($from_record_numLdbt, $records_per_pageLdbt);
$numLdbt = $stmtLdbt->rowCount();

if($numLdbt > 0){
    $categories_arrLdbt = array();
    $categories_arrLdbt["records"] = array();
    $categories_arrLdbt["paging"] = array();
    
    while ($rowLdbt = $stmtLdbt->fetch(PDO::FETCH_ASSOC)){
        extract($rowLdbt);
        $category_itemLdbt = array(
            "id" => $id,
            "name" => $name,
            "description" => html_entity_decode($description),
            "created" => $created,
            "modified" => $modified
        );
        array_push($categories_arrLdbt["records"], $category_itemLdbt);
    }
    
    $total_rowsLdbt = $categoryLdbt->countLdbt();
    $page_urlLdbt = "{$home_urlLdbt}categories/read-paging-cat.php?";
    $pagingLdbt = $utilitiesLdbt->getPagingLdbt($pageLdbt, $total_rowsLdbt, $records_per_pageLdbt, $page_urlLdbt);
    $categories_arrLdbt["paging"] = $pagingLdbt;
    
    http_response_code(200);
    echo json_encode($categories_arrLdbt);
}
else{
    http_response_code(404);
    echo json_encode(array("message" => "No categories found."));
}
?>