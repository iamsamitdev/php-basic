<?php
    require_once 'connect_db.php';
    
    try {
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");

        // กำหนดค่าพารามิเตอร์
        $stmt->bindParam(':id', $id);

        // กำหนดค่าตัวแปร
        $id = 5; // ID ของผู้ใช้ที่ต้องการลบ

        // รันคำสั่ง SQL
        $stmt->execute();
        echo "ลบข้อมูลผู้ใช้เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล: " . $e->getMessage();
    }
?>