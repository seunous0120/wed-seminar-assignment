<?php
//lesson2-1
$num_A = mt_rand(0, 100);
$num_B = mt_rand(0, 100);
echo "変数A：" . $num_A . "\n";
echo "変数B：" . $num_B . "\n";
if ($num_A > $num_B) {
    echo $num_A . "\n";
} elseif ($num_A < $num_B) {
    echo $num_B . "\n";
} else {
    echo "変数Aと変数Bは等しいです\n";
}

//lesson2-2
if ($num_A % 2 == 0) {
    echo "変数Aは偶数です。\n";
} else {
    echo "変数Aは奇数です。\n";
}
if ($num_B % 2 == 0) {
    echo "変数Bは偶数です。\n";
} else {
    echo "変数Bは奇数です。\n";
}

//lesson2-3
$scoreA = mt_rand(0, 100);
echo "得点は" . $scoreA . "です。";
switch (true) {
    case 100 == $scoreA :
        echo "成績判定はAAです。\n";
        break;
    case  90 <= $scoreA :
        echo "成績判定はAです。\n";
        break;
    case  80 <= $scoreA :
        echo "成績判定はBです。\n";
        break;
    case  70 <= $scoreA :
        echo "成績判定はCです。\n";
        break;
    case  60 <= $scoreA :
        echo "成績判定はDです。\n";
        break;
    case  60 > $scoreA :
        echo "成績判定はEです。\n";
        break;
}

//lesson2-4
$num_C = mt_rand(-5, 5);
echo $num_C;
switch (true) {
    case $num_C == 0 :
        echo "はゼロです\n";
        break;
    case $num_C > 0 :
        echo "は正の数です\n";
        break;
    case $num_C < 0 :
        echo "は負の数です\n";
        break;
}

//lesson2-5
$age = mt_rand(0, 200);
echo $age;
switch (true) {
    case $age >= 0 and $age <= 5:
        echo "才は無料です。";
        break;
    case $age >= 6 and $age <= 12:
        echo "才は200円です。";
        break;
    case $age >= 13 and $age <= 70:
        echo "才は500円です。";
        break;
    case $age >= 70:
        echo "才は無料です。";
        break;
}

?>