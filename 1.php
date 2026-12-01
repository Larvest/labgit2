<?php

$array = [9, 12, 2, 41, 4, 7];

$min = $array[0];
$max = $array[0];

$minIndex = 0;
$maxIndex = 0;

for ($i = 0; $i < count($array); $i++) {

    if ($array[$i] < $min) {
        $min = $array[$i];
        $minIndex = $i;
    }

    if ($array[$i] > $max) {
        $max = $array[$i];
        $maxIndex = $i;
    }
}

$temp = $array[$minIndex];
$array[$minIndex] = $array[$maxIndex];
$array[$maxIndex] = $temp;

print_r($array);
