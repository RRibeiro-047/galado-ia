<?php

function askAI($message){

$api = "SUA_API";

$data = [
"model"=>"gpt-4o-mini",
"messages"=>[
["role"=>"user","content"=>$message]
]
];

$ch = curl_init("https://api.openai.com/v1/chat/completions");

curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch, CURLOPT_POST,true);

curl_setopt($ch, CURLOPT_HTTPHEADER,[
"Authorization: Bearer $api",
"Content-Type: application/json"
]);

curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($data));

$response = curl_exec($ch);

$result = json_decode($response,true);

return $result["choices"][0]["message"]["content"];

}