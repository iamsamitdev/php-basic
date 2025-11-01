<?php
$boolean = true; // Boolean
$integer = 42; // Integer
$float = 3.14; // Float
$string = "Hello, World!"; // String
$array = array("apple", "banana", "cherry"); // Array
class Car { // Object
    public $color;
    public function __construct($color) {
        $this->color = $color;
    }
}
    
$myCar = new Car("red");
$nullValue = NULL; // NULL

echo "Boolean: $boolean<br>";
echo "Integer: $integer<br>";
echo "Float: $float<br>";
echo "String: " . $string . "<br>";
echo "Array: " . implode(", ", $array) . "<br>";
echo "Object: " . $myCar->color . "<br>";
echo "NULL: " . ($nullValue === NULL ? "null" : "not null") . "<br>";

?>