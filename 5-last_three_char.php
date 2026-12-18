<?php

$text = "abdelrahman";

// First Way
$last3char = substr($text,-3);
echo $last3char. "<br>";

// Second Way
for($i = 0 ; $i < strlen($text); $i++ ){
    if($i == strlen($text) - 1 || $i == strlen($text) - 2||$i == strlen($text) - 3){
        echo $text[$i];
    }  
}
