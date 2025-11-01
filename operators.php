<?php
    $a = 10;
    $b = 3;
    $name = "John Doe";
    $age = 70;
    $sum = $a + $b; // ผลลัพธ์: 15
    $isEqual = ($a == $b); // ผลลัพธ์: false
    $isAdult = ($age >= 18) && ($age <= 65); // ผลลัพธ์: false
    $greeting = "Hello, " . $name; // ผลลัพธ์: "Hello, John Doe"
    // $result = $a / $b;
    $result = $a % $b; // หารเอาเศษ (modulus) mod
    $more = --$a;
    $extend = $a += 20;

    echo "Sum: " . $sum . "<br>";
    echo "Is Equal: " . ($isEqual ? "true" : "false") . "<br>";
    echo "Is Adult: " . ($isAdult ? "true" : "false") . "<br>";
    echo "Greeting: " . $greeting . "<br>";
    echo "Division Result: " . $result . "<br>";
    echo "More (after pre-increment): " . $more . "<br>";
    echo "Extend (after adding 20): " . $extend . "<br>";
    
?>