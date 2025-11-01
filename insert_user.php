<?php

    require_once "connect_db.php"; // error แล้วโปรแกรมหยุดทำงาน

    try {
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, password, role) VALUES (:firstname, :lastname, :email, :password, :role)");

        // กำหนดค่าพารามิเตอร์
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':role', $role);

        // กำหนดค่าตัวแปร
        $firstname = "สมศรี";
        $lastname = "ใจดี";
        $email = "somsri@example.com";
        $password = "securepassword";
        $role = "admin";

        // รันคำสั่ง SQL
        $stmt->execute();
        echo "เพิ่มข้อมูลผู้ใช้เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการเพิ่มข้อมูล: " . $e->getMessage();
    }