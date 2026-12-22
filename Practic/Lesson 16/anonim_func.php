<h1>Анонимные функции</h1>


<h2>Применение коллбека </h2>

 <?php


$nums = [22, 4, 5, 77 ,49, 8];

$res = array_map (function($num) {


return $num **2;


} ,

$nums);

var_dump ($res);



?>



<h2>  Анонимные функции в переменных</h2>

<?php

$func = function ($a) {


return $a **3;

} ; 

echo $func(3);



?>


<h2>Захват внешних переменных</h2>


<?php

$k = 5;


$res = array_filter ($nums , function($num) use ($k) {

return $num % $k == 0;


});


var_dump ($res);

?>