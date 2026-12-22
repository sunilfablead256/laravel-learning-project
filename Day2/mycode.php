<?php

// count() give the number of items in an array
$cars = array("Volvo", "BMW", "Toyota");
echo "number of items in the array: " . count($cars);
echo "<br>";
echo "first item of the array: " . $cars[0];
echo "<br>";
$cars[2] = "Frod";

// array after modify in the item
echo "array after modify in the item: ";
foreach ($cars as $car) {
    echo $car . " , ";
}
print "<br>";
// associative array
$car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
var_dump($car);
echo "<br>";

// changing the value of an item in associative array
$car["year"] = 2026;
var_dump($car);
print "<br>";

// prinring the associative array using foreach loop
foreach ($car as $key => $value) {
    echo $key . ":" . $value . "<br> ";
}
print "<br>";

//arrays with both indexed and named keys
$myArr = [];
$myArr[0] = "apples";
$myArr[1] = "bananas";
$myArr["fruit"] = "cherries";
print_r($myArr);
print "<br>";

// array in php have function in that 
function myFunction() { // function in array
  echo "I come from a function!";
}

$myArr = array("Volvo", 15, "myFunction"); // array with function 

$myArr[2](); // calling the function of the array with parenthesis and without () parenthesis function will not work

echo "<br>";
//The array_push() function is used to add one or more array items to the end of an existing array.
array_push($myArr, "Orange", "Kiwi", "Lemon");
print_r($myArr);
print "<br>";

$x = 75;
function testglobal(){
    echo "global variable x has value " . $GLOBALS['x'];
}
testglobal();

print "<br>";

$str = "Sunil Solanki";
$pattern = "/sunil/i"; // i is for case insensitive
if(preg_match($pattern, $str)){
    echo "pattern matched";
}
else{
    echo "pattern not matched";
}
