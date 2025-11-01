<?php
    // อาร์เรย์แบบดัชนี (Indexed Array)
    $fruits = array("apple", "banana", "cherry");
    $names = array("John", "Mary", "Peter");

    // การเข้าถึงค่าของอาร์เรย์
    echo "First fruit: " . $fruits[0] . "<br>"; // ผลลัพธ์: apple
    echo "Second name: " . $names[1] . "<br>"; // ผลลัพธ์: Mary

    // อาร์เรย์แบบดัชนี (Indexed Array)
    $fruits = ["apple", "banana", "cherry"];
    $names = ["John", "Mary", "Peter"];

    // การเข้าถึงค่าของอาร์เรย์
    echo "First fruit: " . $fruits[0] . "<br>"; // ผลลัพธ์: apple
    echo "Second name: " . $names[1] . "<br>"; // ผลลัพธ์: Mary

    // อาร์เรย์แบบเชิงสัมพันธ์ (Associative Array)
    $person = array(
        "name" => "John Doe",
        "age" => 30,
        "city" => "New York"
    );

    // การเข้าถึงค่าของอาร์เรย์
    echo "Name: " . $person["name"] . "<br>";
    echo "Age: " . $person["age"] . "<br>";
    echo "City: " . $person["city"] . "<br>";

    // การวนลูผ่านอาร์เรย์
    foreach ($person as $k => $v) {
        echo "$k<br>";
    }
