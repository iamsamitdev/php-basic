<?php
    // กำหนดค่าการเชื่อมต่อฐานข้อมูล mysql
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "sample_db";
    $dbport = "3306";

    // สร้างตัวแปร PDO
    try {
        $conn = new PDO("mysql:host=$host;port=$dbport;dbname=$dbname;charset=utf8", $username, $password);
        // ตั้งค่าโหมดข้อผิดพลาด PDO เป็นข้อยกเว้น
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo "เชื่อมต่อฐานข้อมูล MySQL เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล MySQL: " . $e->getMessage();
    }
?>