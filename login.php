<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'config/database.php';
include_once 'objects/user.php';

$databaseLdbt = new DatabaseLdbt();
$dbLdbt = $databaseLdbt->getConnectionLdbt();

$userLdbt = new UserLdbt($dbLdbt);

// Read the raw POST data
$content = trim(file_get_contents("php://input"));

// If content is empty, show error
if(empty($content)) {
    http_response_code(400);
    echo json_encode(array("message" => "Empty request body."));
    exit();
}

// Decode JSON
$decoded = json_decode($content, true);

// If JSON decode failed
if($decoded === null) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid JSON format."));
    exit();
}

// Check required fields
if(isset($decoded['User_Name'], $decoded['Password'])){
    $userLdbt->User_NameLdbt = $decoded['User_Name'];
    $userLdbt->PasswordLdbt = $decoded['Password'];
    
    if($userLdbt->userExistLdbt()){
        http_response_code(200);
        echo json_encode(array(
            "message" => "Log-In Successful",
            "user_id" => $userLdbt->idLdbt,
            "user_name" => $userLdbt->User_NameLdbt,
            "first_name" => $userLdbt->First_NameLdbt,
            "last_name" => $userLdbt->Last_NameLdbt
        ));
    }
    else{
        http_response_code(401);
        echo json_encode(array("message" => "Log-In Failed! Invalid User Name or Password."));
    }
}
else{
    http_response_code(400);
    echo json_encode(array("message" => "Unable to log-in. Data is incomplete."));
}
?>