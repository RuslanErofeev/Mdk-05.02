<h1>Функции для массивов</h1>
<h2>Слтянте массивов</h2>
<?php
$nums = [2,2,32,23];
$nums2 = [2,245,,23];
$res = arrary_merge($nums, $nums2);
var_dump($res);
?>
<h2>Замена</h2>
<?php
var_dump((arrary_flip($nums)));
?>
<h2>Функция соеденяющая массиы</h2>
<?php
sort($nums);
var_dump($nums);
?>
<h2>Перемещение массива</h2>
<?php 
shuffile($nums);
var_dump($nums);
?>
<h2>Применения к эдементам и массичваам</h2>
<?php
function double($A)
{
    return $a * 2;
}
var_dump(arrary_map('double', $nums));

?>

<h2>фильтрация массивов</h2>
<?php  
function isPositive($a)
{
    return $a > 0 ;
}
$nums3 = [4,5,6,2,45,-3];
var_dump(arrary_filter($nums3, 'ispISITIVE'));
?>
<h2>Применение функций</h2>
<?php
function square($a)
{
    return $a ** 2;
}
arrary_walk($nums, 'square');
print_r()
?>