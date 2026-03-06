<?php

function executeCommand($message){

if(strpos($message,"abrir google")){

return [
"action"=>"open",
"url"=>"https://google.com"
];

}

if(strpos($message,"tocar música")){

return [
"action"=>"music"
];

}

return null;

}