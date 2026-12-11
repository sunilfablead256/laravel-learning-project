<?php
namespace Task; // namespace
class User{
    public $name;
    public $age;
    function __construct($name,$age) // constructor
    {
        $this->name = $name;
        $this->age = $age;
    }
    function getUser(){ // method
        echo "Your name is " . $this->name ." and your age is " . $this->age . "<br>";
    }
    function sayHello(){
        echo "Hello ". $this->name . "<br>";
    }
}

class Product extends User{
    public $productName;
    public $productPrice;
}

use Override;
use \Task\User as U;

$user1 = new U("Sunil","18"); // namespace use as a alias
$user1->sayHello();
$user1->getUser();
echo "<br>";
$user2 = new U("Sneh","25"); //namespace use as a alias
$user2->sayHello();
$user2->getUser();
echo "<br>";
?>
<?php
interface Vehicle{ //interface
    public function haveWheel(); 
}
class Bike implements Vehicle{
    #[Override]
    public function haveWheel()
    {
        echo "Bike has two wheel";
    }
}
$bike = new Bike();
$bike->haveWheel();
?>