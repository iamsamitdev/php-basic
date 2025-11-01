<?php
    // ตัวอย่างการเขียนเงื่อนไขด้วย if, elseif, else
    $age = 0;

    if ($age > 0) {
        if ($age < 18) {
            echo "You are a minor.<br>";
        } elseif ($age >= 18 && $age <= 65) {
            echo "You are an adult.<br>";
        } else {
            echo "You are a senior citizen.<br>";
        }
    } else {
        echo "Invalid age value.<br>";
    }

    // ตัวอย่างการใช้ switch case
    $day = "Monday";

    switch ($day) {
        case "Monday":
            echo "Start of the work week.<br>";
            break;
        case "Friday":
            echo "End of the work week.<br>";
            break;
        default:
            echo "It's just another day.<br>";
    }

