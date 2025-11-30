<?php
function sumOfMaxElementIndices($matrix) {
    $maxValue = $matrix[0][0];
    $maxRow = 0;
    $maxCol = 0;

    for ($i = 0; $i < count($matrix); $i++) {
        for ($j = 0; $j < count($matrix[$i]); $j++) {
            if ($matrix[$i][$j] > $maxValue) {
                $maxValue = $matrix[$i][$j];
                $maxRow = $i;
                $maxCol = $j;
            }
        }
    }

    return $maxRow + $maxCol;
}