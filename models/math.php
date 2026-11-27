
<?php
// Student: Ghaida Alhadi | Student ID: 2306299

function powerNumber($base, $exponent) {

    if ($base == 0 && $exponent < 0) {
        return "Undefined";
    }

    $result = 1;
    $times = $exponent;

    if ($exponent < 0) {
        $times = -$exponent;
    }

    for ($i = 0; $i < $times; $i++) {
        $result = $result * $base;
    }

    if ($exponent < 0) {
        return 1 / $result;
    }

    return $result;
}
