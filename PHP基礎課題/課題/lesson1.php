<?php

//lesson1-1
$text = "Hello World\n";
echo $text;
//lesson1-2
$name = "奥田";
echo "Welcome " . $name . "\n";
//lesson1-3
$apple_num = 3;
$apple_price = 200;
$orange_num = 4;
$orange_price = 100;

echo $apple_num * $apple_price + $orange_num * $orange_price . "\n";

//lesson1-4
$color_array = ["red", "blue", "green"];
echo $color_array[1] . "\n";

//lesson1-5
$human_data = [
    "sato" => [ "名前" => "佐藤", "年齢" => "３６才", "職業" => "営業" ],
    "tanaka" => [ "名前" => "田中", "年齢" => "２３才", "職業" => "事務" ],
    "yosida" => [ "名前" => "吉田", "年齢" => "５４才", "職業" => "社長" ]
];
echo $human_data[ "tanaka" ][ "年齢" ];
?>