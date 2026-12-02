<h1>Практическая 5</h1>

<h2>задание 2</h2>
<?php
$str = ("На улице сегодня отличная погода");
$spaces = 0; // подсчет пробелов

// Перебираем строку по одной букве
foreach (mb_str_split($str) as $char) { // разбтвает на массивы
    
    // Если встретили пробел — прибавляем 1
    if ($char === ' ') {
        $spaces = $spaces + 1;
    }
    
    // Если встретили точку — останавливаем цик
    if ($char === '.') { // ===
        break;
    }
}

// Слов всегда на 1 больше, чем пробелов
$words = $spaces + 1;

echo $words;
?>


<h2>Задача 3</h2>
<?php

$text = "Получили стипендию и купили что-то полезное!";

// 1. Извлекаем все слова из строк
preg_match_all('/[а-яёa-z]+/iu', $text, $matches);
$words = $matches[0];

echo "Исходная строка: $text\n\n";
echo "Найденные слова:\n";

// Перебираем каждое слово
foreach ($words as $word) {
    //  'А' и 'а' считались одинаковыми
    $lowerWord = mb_strtolower($word, 'UTF-8');
    
    // Получаем длину слова
    $length = mb_strlen($lowerWord, 'UTF-8');
    
    // Берем первую и последнюю буквы
    $firstChar = mb_substr($lowerWord, 0, 1, 'UTF-8');
    $lastChar = mb_substr($lowerWord, -1, 1, 'UTF-8');
    

    if ($firstChar === $lastChar) {
        echo $word . "\n";
    }
}
?>

<h2>Задача 4</h2>
<form actions="">
    <p>Введите строку:</p>
    <input name="str">
    <input type="submit" value="Отправить">
</form>
<?php
function differentSymbol($str) {
}
if(isset($_GET['str'])){
    $str = $_GET['str'];
    echo "Была строка - $str <br>";
    $len = strlen($str);
    $array = [];
    $count = 0;
    for ($i = 0; $i < $len; $i++){
        $bukva = $str[$i];
        for ($j = 0; $j < $count; $j++){
            if ($array[$j] == $bukva){
                break;
            }
        }
        if ($j == $count){
            $array[$j] = $bukva;
            $count++;
        }
    }
    echo "Различных символов: $count - ";
    foreach ($array as $buk){
        echo $buk, ' ';
    }
}
?>

<h2>Задача 5</h2>
<form actions="">
    <p>Введите строку:</p>
    <input name="str">
    <input type="submit" value="Отправить">
</form>
<?php
if(isset($_GET['str'])){
    $str = $_GET['str'];
    echo "Дана строка - $str <br>";
    $len = strlen($str);
    $summR = 0;
    $summK = 0;
    $summT = 0;
    for ($i = 0; $i < $len; $i++){
        if ($str[$i] == 'r'){
            $summR += 1; 
        }
        if ($str[$i] == 'k'){
            $summK += 1; 
        }
        if ($str[$i] == 't'){
            $summT += 1; 
        }
    }
    echo "$summR букв r  <br>";
    echo "$summK букв k <br>";
    echo "$summT букв t <br>";
}
?>

<h2>Задание 6</h2>
<?php
?>









?>