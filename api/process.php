<?php

$data = json_decode(file_get_contents("php://input"), true);

$message = strtolower($data["message"]);

$response = "";

if(strpos($message,"hora") !== false){

$response = "Agora são ".date("H:i");

}

elseif(strpos($message,"dia") !== false){

$response = "Hoje é ".date("d/m/Y");

}

else{

$response = "Desculpe, não entendi.";

}

echo json_encode([
"response"=>$response
]);