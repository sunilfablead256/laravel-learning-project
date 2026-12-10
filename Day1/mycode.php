<?php
$x = 5;
$y = 4;
echo $x + $y;
echo "$x + $y <br>";

function myfunction(){
    $x = 10;
    global $y;
    echo "value of x inside the function is $x <br>";
    echo "value of y(global variable) inside the function is $y <br>";
}
myfunction();
echo "value of x outside the function is $x";
print "<br>";
print "hello world";
?>