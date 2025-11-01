<?php
    // for loop
    for ($i = 1; $i < 5; $i++) {
        echo "Iteration: $i<br>";
    }

    // while loop
    $j = 0;
    while ($j < 5) {
        echo "Iteration: $j<br>";
        $j++;
    }

    // do...while loop
    $k = 0;
    do {
        echo "Iteration: $k<br>";
        $k++;
    } while ($k > 5);


    // foreach loop
    $fruits = array("apple", "banana", "cherry");
    // echo $fruits[0];
    // นับจำนวนผลไม้ในอาเรย์
    echo count($fruits)."<br>";

    for ($i = 0; $i < count($fruits); $i++) {
        echo $fruits[$i] ."<br>";
    }

    foreach ($fruits as $a) {
        // เอาแค่ 2 ตัวแรก
        if ($a == "cherry") {
            break;
        }
        echo "Fruit: $a<br>";
    }
