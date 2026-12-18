<?php

$text = "abdelrahman";

// First Way
$newText = substr($text, 3);
echo $newText . "<br>";

// Second Way
$newText1 = str_replace(substr($text, 0,3),"",$text);
echo $newText1;