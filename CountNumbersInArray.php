<?php

/**
 * Counts how many times each integer appears in an array.
 *
 * @param int[] $arr
 * @return array<int, int> A map of each value to its occurrence count
 */
function countNumbersInArray(array $arr): array
{
    $counts = [];

    foreach ($arr as $value) {
        $counts[$value] = ($counts[$value] ?? 0) + 1;
    }

    return $counts;
}

/**
 * Prints the occurrence counts for an array.
 *
 * This wrapper keeps the original function name available for existing calls.
 *
 * @param int[] $arr
 */
function plusMinus(array $arr): void
{
    print_r(countNumbersInArray($arr));
}
