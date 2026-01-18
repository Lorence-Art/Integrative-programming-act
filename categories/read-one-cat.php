<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header('Content-Type: application/json');

include_once '../config/database.php';
include_once '../objects/category.php';

$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$categoryLdbt = new CategoryLdbt($dbLdbt);
$categoryLdbt->idLdbt = isset($_GET['id']) ? $_GET['id'] : die();

$categoryLdbt->readOneLdbt();

if($categoryLdbt->nameLdbt != null){
    $category_arrLdbt = array(
        "id" => $categoryLdbt->idLdbt,
        "name" => $categoryLdbt->nameLdbt,
        "description" => $categoryLdbt->descriptionLdbt,
        "created" => $categoryLdbt->createdLdbt,
        "modified" => $categoryLdbt->modifiedLdbt
    );
    
    http_response_code(200);
    echo json_encode($category_arrLdbt);
}
else{
    http_response_code(404);
    echo json_encode(array("message" => "Category does not exist."));
}
?>