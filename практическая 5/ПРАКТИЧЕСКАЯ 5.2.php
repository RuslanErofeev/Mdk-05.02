
<?php


$str = "Привет (мир) и код";

$start = strpos($str, '(');
$end = strpos($str, ')');

if ($start !== false && $end !== false && $end > $start) {
    $inside = substr($str, $start + 1, $end - $start - 1);
    echo $inside; // мир
}
