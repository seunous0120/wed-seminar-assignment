<?php
//lesson3-1
for ($i = 1; $i <= 10; $i++){
    echo $i . "\n";
}

//lesson3-2
$numA = 1;
$numB = 50;
$sum = 0;
for ($i = $numA; $i <= $numB; $i++){
    $sum += $i;
}
echo "1から50までの数字の合計は" . $sum . "です。\n";

//lesson3-3
$numA = 1;
$numB = 10;
$array = [];
for ($i = $numA; $i <= $numB; $i++){
    $array[] = $i;
}
print_r($array);
rsort($array);
foreach ($array as $element) {
    echo $element . "\n";
}

?>