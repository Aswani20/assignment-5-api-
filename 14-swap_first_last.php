<?php

$digit = 12345;

$strDigit = (String) $digit;

$firstDigit = $strDigit[0];
$lastDigit =  $strDigit[strlen($strDigit)-1];
$middleDigit = substr($strDigit, 1, -1);


echo $lastDigit . $middleDigit . $firstDigit;