<?php
class Fruit{
    
    //properties
    public $name;
    public $color;

    //setter method
    function setter($name,$color){
        $this->name = $name;
        $this->color = $color;
    }

    //getter method
    function getter(){
        echo "Fruit name is : ".$this->name ." and its color is : ".$this->color ."<br>";
    }
}

// creating object of fruit class
echo "first object of fruit class <br>";
$apple = new Fruit();
$apple->setter("Apple","Red");
$apple->getter();
echo "<br>";

// creating another object of fruit class
echo "second object of fruit class <br>";
$orange = new Fruit();
$orange->setter("Orange","Orange");
$orange->getter();
?>