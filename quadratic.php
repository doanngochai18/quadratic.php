<?php
function solveQuadratic($a, $b, $c) {
    if ($a == 0) {
        return "Đây không phải phương trình bậc 2.";
    }

    $delta = $b*$b - 4*$a*$c;

    if ($delta < 0) {
        return "Phương trình vô nghiệm.";
    } elseif ($delta == 0) {
        $x = -$b / (2*$a);
        return "Phương trình có nghiệm kép: x = $x";
    } else {
        $x1 = (-$b + sqrt($delta)) / (2*$a);
        $x2 = (-$b - sqrt($delta)) / (2*$a);
        return "Phương trình có 2 nghiệm: x1 = $x1, x2 = $x2";
    }
}

echo solveQuadratic(1, -3, 2);
?>
