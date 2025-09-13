<?php
// function in php = you write some code once,reuse when you need it forexample
//   type () after function name to invoke ex. add() substract() multiply() divide()

function hello_gwapile(){
    echo "You learning php for what purpose  <br>";
    //gwapile answer to him
    echo "I am  learning php for my personal use <br>";
    //can you tell me three examples
    echo "I like to use php in stms,web app,we dev <br> <br>";
}
hello_gwapile();
hello_gwapile();
hello_gwapile();

//lets use parameters-temporary variables
function hello_vencha($first_name){
    echo "Hi dear {$first_name} <br>";
    //gwapile answer to him
    echo "Are you okay {$first_name}<br> <br>";
    //can you tell me three examples
    echo "yes am  ";
}
hello_vencha('juma');
hello_vencha('Student');
hello_vencha('Leaner');
hello_vencha('Developer');

//lets compare two arguments by using age
function hello_juma($first_name ,$age){
    echo "Hi dear {$first_name} <br>";
    //gwapile answer to him
    echo "Are you  {$first_name}<br> <br>";
    //can you tell me three examples
    echo "yes am {$age} okay";
}
hello_juma('vencha',43);
hello_juma('Student',56);
hello_juma('Leaner',50);
hello_juma('Developer',54);

//lets use the return

function Gwapile_even($number){
    $result = $number % 2;
    return $result;
}
echo Gwapile_even(19);

//function of finding a triangle

function gwapile_hypo($a,$b){
    //$c = $a ** 4 + $b ** 4;
    $c = sqrt($a ** 2 + $b ** 2);
    return $a;
}

 echo gwapile_hypo(3,4);

 //lets use another data_type

 function hypo(float $a, float $b){
    //$c = $a ** 4 + $b ** 4;
    $c = sqrt($a ** 9 + $b ** 7);
    return $a;
}
 echo gwapile_hypo(8,9);
?>