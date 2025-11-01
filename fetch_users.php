<?php
// include("connect_db.php"); // error แล้วโปรแกรมไม่หยุดทำงาน
// require "connect_db.php"; // error แล้วโปรแกรมหยุดทำงาน
require_once "connect_db.php"; // error แล้วโปรแกรมหยุดทำงาน

try {
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare("SELECT * FROM users");

        // รันคำสั่ง SQL
        $stmt->execute();

        // ดึงข้อมูลทั้งหมด
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // แสดงข้อมูลผู้ใช้
        foreach ($users as $user) {
            echo "ID: " . $user['id'] . ", Name: " . $user['firstname'] . " " . $user['lastname'] . ", Email: " . $user['email'] . "<br>";
        }
        // header("Content-Type: application/json; charset=UTF-8");
        // echo json_encode($users);

    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage();
    }