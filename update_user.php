<?php

    require_once "connect_db.php"; // error แล้วโปรแกรมหยุดทำงาน

    try {
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare("UPDATE users SET firstname = :firstname, lastname = :lastname WHERE id = :id");

        // กำหนดค่าพารามิเตอร์
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':id', $id);

        // กำหนดค่าตัวแปร
        $id = 5; // ID ของผู้ใช้ที่ต้องการอัปเดต
        $firstname = "สมคิด";
        $lastname = "ดีงาม";

        // รันคำสั่ง SQL
        $stmt->execute();
        echo "อัปเดตข้อมูลผู้ใช้เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล: " . $e->getMessage();
    }