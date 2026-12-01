<?php

$array = [7, 7, 1, 1, 1, 1, 3, 3, 8, 8, 8, 2, 2];

$maxCount = 1;
$currentCount = 1;

$maxNumber = $array[0];

for ($i = 1; $i < count($array); $i++) {

    if ($array[$i] == $array[$i - 1]) {

        $currentCount++;

    } else {

        $currentCount = 1;
    }

    if ($currentCount > $maxCount) {

        $maxCount = $currentCount;
        $maxNumber = $array[$i];
    }
}

print "Самая длинная последовательность: {$maxNumber}\n";
print "Количество повторений: {$maxCount}\n";