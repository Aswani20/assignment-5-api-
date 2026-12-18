<?php

$text = "techstudy";
$counter = 0;

for($x=0 ; $x < strlen($text) ; $x++){
    if($text[$x] == "t"){
        $counter++;
    }
}

echo $counter;