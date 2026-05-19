<?php
declare(strict_types=1);


## Array Oddities

$fruits = ["apples", "oranges", "limes"];
// you can count em'
print_r(count($fruits)); // 3

// you can access em'
print_r($fruits[0]); // "apples"
print_r($fruits[4]);
/**
PHP Warning:  Undefined array key 4
 */

// you can print em'
print_r($fruits);
/**
Array
(
[0] => "apples"
[1] => "oranges"
[2] => "limes"
)
 */

// this will mess up your array
$filteredFruits = array_filter($fruits, fn ($name) => str_contains($name, "limes"));

print_r($filteredFruits);
/*
Array
(
    [2] => limes
)
*/

print($filteredFruits[0]);
/*
PHP Warning: Undefined array key 0
*/

// element removal also messes up the array (in-place)
unset($fruits[0]);
print_r($fruits);
/*
Array
(
    [1] => oranges
    [2] => limes
)
*/


$filteredFruitsFixed = array_values($filteredFruits);
print_r($filteredFruitsFixed);
/*
Array
(
    [0] => limes
)
 */

$fruitsFixed = array_values($fruits);
print_r($fruitsFixed);
/*
Array
(
    [0] => oranges
    [1] => limes
)
*/
