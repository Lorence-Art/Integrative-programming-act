<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../objects/category.php';

$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$categoryLdbt = new CategoryLdbt($dbLdbt);

$dataLdbt = json_decode(file_get_contents("php://input"));

if(!empty($dataLdbt->name) && !empty($dataLdbt->description)){
    $categoryLdbt->nameLdbt = $dataLdbt->name;
    $categoryLdbt->descriptionLdbt = $dataLdbt->description;
    $categoryLdbt->createdLdbt = date('Y-m-d H:i:s');
    
    if($categoryLdbt->createLdbt()){
        http_response_code(201);
        echo json_encode(array("message" => "Category was created."));
    }
    else{
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create category."));
    }
}
else{
    http_response_code(400);
    echo json_encode(array("message" => "Unable to create category. Data is incomplete."));
}
?>