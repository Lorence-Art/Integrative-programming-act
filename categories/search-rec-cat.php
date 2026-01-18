<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/core.php';
include_once '../config/database.php';
include_once '../objects/category.php';

$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$categoryLdbt = new CategoryLdbt($dbLdbt);

$keywordsLdbt = isset($_GET["s"]) ? $_GET["s"] : "";
$stmtLdbt = $categoryLdbt->searchLdbt($keywordsLdbt);
$numLdbt = $stmtLdbt->rowCount();

if($numLdbt > 0){
    $categories_arrLdbt = array();
    $categories_arrLdbt["records"] = array();
    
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
    
    http_response_code(200);
    echo json_encode($categories_arrLdbt);
}
else{
    http_response_code(404);
    echo json_encode(array("message" => "No categories found."));
}
?>