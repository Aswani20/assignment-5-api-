<?php

$digit = 25353;

$strDigit = (String) $digit;

$firstDigit = (int) $strDigit[0];
$lastDigit = (int) $strDigit[strlen($strDigit)-1];

echo $firstDigit . "<br>";
echo $lastDigit . "<br>";


echo $firstDigit + $lastDigit;