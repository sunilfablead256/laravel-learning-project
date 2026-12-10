<?php
//  calculator task 

$x = 5;
$y = 10;

// addtion or sum
echo "sum of two numbers is: " . ($x + $y) . "<br>";

// subtraction or difference
echo "difference of two numbers is: " . ($x - $y);

// multiplication or product
print "<br>";
print "product of two numbers is: " . ($x * $y);

// division or quotient
print "<br>";
print "division of two numbers is: " . ($x / $y);

// modulus or remainder
print "<br>";
print "remainder of two numbers is: " . ($x % $y);

// exponentiation or power
print "<br>";
print "power of two numbers is: " . ($x ** $y);


// addtion of two numbers using function
function add ($a,$b){
    print "addition function is called <br>";
    return $a + $b;
}
echo "sum using function is: " . add($x, $y);
?>