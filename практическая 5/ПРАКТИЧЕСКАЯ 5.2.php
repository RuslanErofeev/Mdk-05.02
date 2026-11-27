<h1>Практическая 5ю1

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
    
    // Если встретили точку — останавливаем цикл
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