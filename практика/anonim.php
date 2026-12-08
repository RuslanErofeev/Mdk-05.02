<h1>Анонимные функции</h1>
<h2>прИМЕНЕНИЕ КОЛБЕККА</h2>
<?php
$nums = [22, 34, 3, 4, 5];
$res = array_map(function($nums){
    return $nums ** 2;
}, $nums);

var_dump($res);
?>
<h2>Анонгимные фуекции</h2>
<?php
$func = function($a){
    return $a ** 3;
};
echo $func(3);
?>

<h2>Захват ванешних перемен</h2>
<?php
$k = 5; 
$res = aray_filter($nums, function($bum) use ($k){
    return $num % $k == 0;
});
var_dump($res);

?>
