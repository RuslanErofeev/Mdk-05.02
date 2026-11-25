<h1>Стандартные фунции для строка</h1>
<h2>получение длины -stream_resolve_include_path</h2>
<?php
$str = 'Hello world';
$strR = 'Привет мир';
echo 'Длина  str' . strlen($str) .
'символов' , '<br>';
echo 'Длина strR' . mb_strlen($strR) .
'симвалов' , '<br>';
?>
<h2>Потск под строки</h2>
<?php
$pos = strpos($str, 'worrld');
echo 'Позицтя world - $pjs , <br>';
$pos = mb_strpos($strR, 'мир');
echo "Позиция мир - $pos" , '<br>';
?>
<h2></h2>