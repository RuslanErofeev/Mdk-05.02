<?php
$numbers =[-2,3,1,5,4,3,8];
//возводти массив в 3 степень
$cubes = array_map(function ($num) {
    return $num ** 3; 
}, $numbers);

print_r($cubes);
?>
