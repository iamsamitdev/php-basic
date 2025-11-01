<?php
    // แสดงข้อความ "Hello, World!" บนหน้าเว็บ
    echo "Hello, World!<br>";

    // การสร้างตัวแปรใน php
    /*
      สร้างตัวแปร $name เก็บชื่อ
      สร้างตัวแปร $age เก็บอายุ
    */
    $name = "John Doe";
    $age = 30;

    echo "Hello, $name!, You are $age years old.<br>";

    if ($age >= 18) {
        echo "You are an adult.<br>";
    } else {
        echo "You are a minor.";
    }
?>