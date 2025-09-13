<?php

// if statement = means that- if there are some condition is true,
//.............if condition is false, don't do that condition

//this is the first condition to execute
$age = 18;
$age = -1;
$age = 200;

if ($age <= 11)
{
echo "This is conditional true";
}
elseif ($age <= 0){
    echo "Gwapile says that is invalid age";
}
elseif ($age >=100){
    echo "Gwapile says that is so exceed
    <br>
    <br>
    ";
}
else{
    echo "This conditional is false
    ";
}

//this is the second condition to execute

$adult = false;
$adult = true;

if ($adult == true) {
   echo "Gwapile says you need to enter the correct adult
     <br>
    <br>
   ";
}
else{
    echo "Gwapile says that you must be an adult enter
  
    ";
    
}
//this is the third condition to execute
$hours = 40;
$rate = 15;
$weekly_pay = null;

if ($hours <= $hours) {
    $weekly_pay = $hours * $rate;
}
echo "Gwapile says you need \${$weekly_pay} per week
        <br>
        <br>
";

//this is the first condition to execute
$hours = -1;
$rate = 15;
$weekly_pay = null;

if ($hours <= 0) {
    $weekly_pay = $hours * $rate;
}
elseif($hours <= 40){
    $weekly_pay = $hours * $rate;
}
echo "Gwapile says you need \${$weekly_pay} per week";
?>