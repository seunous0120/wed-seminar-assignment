<?php
//lesson4-1
$numA = 1;
$numB = 100;

for ($i = $numA; $i <= $numB; $i++) {
    if ($i % 10 == 0) {
        echo $i . "\n";
    }
}

//lesson4-2
$even_number_sum = 0;
for ($i = $numA; $i <= $numB; $i++) {
    if ($i % 2 == 0) {
        $even_number_sum += $i;
    }
}
echo "偶数の数値の合計は" . $even_number_sum . "です。\n";

//lesson4-3
for ($i = $numA; $i <= $numB; $i++) {
    switch (true) {
        case $i % 15 == 0:
            echo "FizzBuzz" . "\n";
            break;
        case $i % 3 == 0: 
            echo "Fizz" . "\n";
            break;
        case $i % 5 == 0:
            echo "Buzz" . "\n";
            break;
        default:
            echo $i . "\n";
    }
}

//lesson4-4
$num1 = mt_rand(0, 50);
$num2 = mt_rand(0, 50);
$num3 = mt_rand(0, 50);
$num4 = mt_rand(0, 50);
$num5 = mt_rand(0, 50);
$num_max = $num1;

echo $num1 . " " . $num2 . " " . $num3 . " " . $num4 . " " . $num5 . "\n";

for ($i = 1; $i <= 5; $i++) {
    if ($num_max < ${"num" . $i}) {
            $num_max = ${"num" . $i};
    }
}
echo "最大値は" . $num_max . "です。\n";

//lesson4-5
$chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
$chars_max = mb_strlen($chars);
$text_length = random_int(1, 10);
$gen_text = "";
$random_num = mt_rand(1, 3);
if ($random_num == 1) {
    for ($i = 0; $i < $text_length / 2; $i++) {
        $text[] = $chars[random_int(0, $chars_max - 1)];
    }
    if ($text_length % 2 == 0) {
        $reverse_text = array_reverse($text);
    } else {
        $text_head = array_slice($text, 0, floor($text_length / 2));
        $reverse_text = array_reverse($text_head);
    }
    for ($i = 0; $i < $text_length; $i++) {
        $gen_text = implode("",array_merge($text, $reverse_text));
    }
} else {
    for ($i = 0; $i < $text_length; $i++) {
        $gen_text .= $chars[random_int(0, $chars_max - 1)];
    }
}

echo $gen_text . "\n";
if (strlen($gen_text) == 1) {
    echo "この文字列は１文字です。";
} else {
    for ($i = 1; $i <= ceil($text_length / 2); $i++) {
        if ($i == ceil($text_length / 2)) {
            if ($text_length % 2 == 0){
                if ($gen_text[$i - 1] == $gen_text[$text_length - $i]) {
                    echo "この文字列は回文です。";
                } else {
                    echo "この文字列は回文ではありません。";
                }
            } else {
                echo "この文字列は回文です。";
            }
        } else {
            if ($gen_text[$i - 1] !== $gen_text[$text_length - $i]) {
                echo "この文字列は回文ではありません。";
                break;
            }
        }
    }
}


?>
