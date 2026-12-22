<?php
namespace Mycode; // namespace is used to avoid name collision in classes and functions
class Fruit{
    
    //properties
    public $name;
    public $color;

    //setter method
    // function setter($name,$color){
    //     $this->name = $name;
    //     $this->color = $color;
    // }

    //constructor method
    function __construct($name,$color)
    {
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
$apple = new Fruit("Apple", "Red");

// direct assign name value to property because it is public property
// $apple = new Fruit();
// $apple->name = "Apple";


// $apple->setter("Apple","Red");
$apple->getter();
echo "<br>";

// creating another object of fruit class
echo "second object of fruit class <br>";
$orange = new Fruit("Orange", "Orange");
// $orange->setter("Orange","Orange");
$orange->getter();
echo "<br>";


// inheritance
echo "inheritance example <br>";
class Starfruit extends Fruit{
    function test(){
        echo "I have saur test";
    }
}
$starfruit = new Starfruit("Starfruit", "Yellow");
$starfruit->getter();
$starfruit->test();
echo "<br>";
echo "<br>";


//const keyword used to declare constant value in class
class Goodbye{
    const MESSAGE = "Thank you for visiting us have a good day!";

    function message(){
        echo self::MESSAGE; // to call constant value inside class we use self keyword
    }
}
echo Goodbye::MESSAGE; // to call constant value outside class we use class name then two (::) and const variable name
echo "<br>";
$goodbye = new Goodbye();
$goodbye->message();
echo "<br>";
echo "<br>";

//interface
echo "interface example <br>";
interface Animal{
    public function makeSound();
}

class Dog implements Animal{
    public function makeSound(){
        echo "Woof! Woof!";
    } 
    use hello; // use keyword is used to include trait in class
}
$dog = new Dog();
$dog->makeSound();
echo "<br>";
echo "<br>";
$dog->sayHello();

//trait
trait hello{ // trait is use to resue the code in multiple classes and reduce the code repetition
    public function sayHello(){
        echo "trait example <br>";
        echo "Hello, I am a trait!";
    }
}

class Greeting{
    public static function sayHello(){ // static method is used to call method without creating object of class
        echo "Hello from the greeting class!";
    }
}
echo "<br>";
echo "<br>";

echo "static method example <br>";
Greeting::sayHello(); // calling static method without creating object of class

//namespace example
echo "<br>";
echo "<br>";
echo "namespace example <br>";
class Test{
    public $name;
    public $age;
    public function info(){
        echo "My name is ".$this->name." and my age is ".$this->age;
    }
}

$test = new \Mycode\Test;
$test->name = "lion";
$test->age = 50;
$test->info();
echo "<br>";
echo "<br>";

echo "namespace example with alias <br>";
use \Mycode\Greeting as G;
$greet = new G();
$greet->sayHello();
?>