<h2> Задача 1 </h2>


<?php

$str = "Пример (текст внутри) строки";

echo $str , '<br>', '<br>'; 

$start = strpos($str, "(");
$end = strpos($str, ")");

$result = substr($str, $start + 1, $end - $start - 1);

echo $result;

?>





<h2> Задача 2 </h2>


<?php

$str = "Я изучаю PHP строковые функции.";

echo $str , '<br>', '<br>';

$str = rtrim($str, ".");

$arr = explode(" ", $str);

$str2 = implode(" ", $arr);

$count = substr_count($str2, " ") + 1;

echo $count;

?>



<h2> Задача 3 </h2>

<?php

$str = 'дом топот уровень папа мама';


$words = explode (" " , $str);





?>






<h2> Задача 4 </h2>


<?php

$str = "привет мир";

$arr = mb_str_split($str);

$arr = array_unique($arr);

echo implode(" ", $arr);

echo "<br>Количество: " . count($arr);

?>





<h2> Задача 5 </h2>



<?php

$str = "rkt hello rrr kkk ttt";

$r = substr_count($str, "r");
$k = substr_count($str, "k");
$t = substr_count($str, "t");

$count = $r + $k + $t;

echo $count;

?>




<h2> Задача 6 </h2>


<?php

$str = "я изучаю программирование на php";

$words = explode(" ", $str);

$lengths = array_map("mb_strlen", $words);

echo "Самое короткое слово: " . min($lengths);

echo "<br>Самое длинное слово: " . max($lengths);

?>




<h2> Задача 7 </h2>



<?php

$str = "мамааа пошлаааа гулять";

preg_match_all("/а+/u", $str, $matches);

$lengths = array_map("mb_strlen", $matches[0]);

echo max($lengths);

?>




<h2> Задача 8 </h2>


<?php

$str = "Привет (как дела) сегодня";

$start = strpos($str, "(");

$end = strpos($str, ")");

$length = $end - $start + 1;

$result = substr_replace($str, "", $start, $length);

echo $result;

?>