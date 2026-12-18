<?php


$number = 121;
$copyNumber = $number;
$reversed = 0;
while($number != 0){
    $rem = $number % 10;
    $reversed = ($reversed * 10) + $rem;
    $number = (int) ($number / 10);
}

echo $copyNumber . "<br>";
echo $reversed . "<br>";


if($copyNumber == $reversed){
    echo "palindrome";
}else{
    echo "not palindrome";
}
