<?php
    // ฟังก์ชันที่ไม่มีพารามิเตอร์
    function sayHello() {
        echo "Hello, World!<br>";
    }

    // ฟังก์ชันที่มีพารามิเตอร์
    function greet($name) {
        echo "Hello, $name!<br>";
    }

    // ฟังก์ชันที่มีค่าผลลัพธ์
    function add($a, $b) {
        return $a + $b;
    }

    // เรียกใช้งานฟังก์ชัน
    sayHello();
    greet("Alice");
    echo add(5, 10) . "<br>";


    // ฟังก์ชันแบบรีเคอร์ซีฟ (Recursive Function)
    function factorial($n) {
        if ($n <= 1) {
            return 1;
        } else {
            return $n * factorial($n - 1);
        }
    }

    // เรียกใช้งานฟังก์ชัน
    echo "Factorial of 5: " . factorial(5) . "<br>"; // ผลลัพธ์: 120 มาจาก 5! = 5 × 4 × 3 × 2 × 1

    // ฟังก์ชันแบบแอนนอนิมัส (Anonymous Function)
    $greet = function($name) {
        echo "Hello, $name!<br>";
    };

    // เรียกใช้งานฟังก์ชัน
    $greet("Jane");

    // ฟังก์ชันแบบลูกศร (Arrow Function) - PHP 7.4 ขึ้นไป
    $add = fn($a, $b) => $a + $b;

    // เรียกใช้งานฟังก์ชัน
    $sum = $add(3, 7);
    echo "Sum: $sum<br>"; // ผลลัพธ์: 10