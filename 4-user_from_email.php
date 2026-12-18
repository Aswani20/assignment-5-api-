<?php

// First Way
$email = "matrix511997@gmail.com";

$list = explode("@", $email);

$user_name = $list[0];

echo $user_name . "<br>";


// Second Way
$user_name1 = substr($email, 0, strpos($email, "@"));

echo $user_name1 . "<br>";


// Third Way
for($i = 0 ; $i<strlen($email) ; $i++){
    if($email[$i] != "@"){
        echo $email[$i];
    }else{
        break;
    }
}