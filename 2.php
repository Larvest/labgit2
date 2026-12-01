<?php

$array = [
    [3, 1, 6],
    [9, 4, 2],
    [7, 8, 9]
];

$sum = 0;

for ($i = 0; $i < count($array); $i++) {

    for ($j = 0; $j < count($array[$i]); $j++) {
        print $array[$i][$j] . " ";
    }

    print "\n";
}

for ($i = 0; $i < count($array); $i++) {
    $sum += $array[$i][$i];
}

print $sum;