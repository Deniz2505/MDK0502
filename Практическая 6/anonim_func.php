<h2> Задание 1</h2>

<?php

$numbers = [1 , 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];


$evenNumbers  = array_filter ($numbers , function ($number) {

return $number % 2 ==0;

}) ; 

if (count ($evenNumbers) == 0) {

echo "Чётных чисел в массиве нет";

} else {

echo "Чётные числа:";
print_r ($evenNumbers);

}





?>



<h2> Задание 2</h2>


<?php


$numbers = [-3 , -2 , -1, 0 , 1 , 2, 3, 4];

print_r ($numbers);

echo "\n";

$cubes = array_map (function ($number) {

return $number ** 3;

} , $numbers);

echo "Кубы чисел:";

print_r ($cubes);




?>


<Задание 3 

$numbers = [2 , 4 ,8 , 16, 32}