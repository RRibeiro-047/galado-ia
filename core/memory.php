<?php

function saveMemory($user,$text){

$conn = new PDO("mysql:host=localhost;dbname=alexa","root","");

$stmt = $conn->prepare("INSERT INTO memory(user,message) VALUES(?,?)");

$stmt->execute([$user,$text]);

}