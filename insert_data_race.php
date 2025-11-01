<?php
require_once "connect_db.php";

// กำหนดค่าตัวแปร
$firstname = "สมศักดิ์";
$lastname  = "ยังคอย";
$email     = "somsak@example.com"; // อีเมลที่อาจจะซ้ำ
$password  = "securepassword";      // ในการใช้งานจริง ควรสลับไปใช้ password_hash()
$role      = "admin";

try {
    // 1. เริ่มต้น Transaction
    $conn->beginTransaction();

    // 2. ตรวจสอบอีเมลซ้ำ พร้อม "ล็อค"
    $checkStmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = :email FOR UPDATE");
    $checkStmt->bindParam(':email', $email);
    $checkStmt->execute();
    $emailExists = $checkStmt->fetchColumn();

    if ($emailExists > 0) {
        // 3. ถ้าพบว่าซ้ำ: แจ้งเตือน และ "ยกเลิก" Transaction
        echo "เกิดข้อผิดพลาด: อีเมล " . htmlspecialchars($email) . " นี้มีผู้ใช้งานแล้ว";
        $conn->rollBack();

    } else {
        // 4. ถ้าไม่ซ้ำ: ดำเนินการ INSERT
        $sql = "INSERT INTO users (firstname, lastname, email, password, role) 
                VALUES (:firstname, :lastname, :email, :password, :role)";
        $stmt = $conn->prepare($sql);

        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password); // อย่าลืม Hash รหัสผ่าน
        $stmt->bindParam(':role', $role);

        $stmt->execute();

        // 5. "ยืนยัน" Transaction (ถ้าทุกอย่างสำเร็จ)
        $conn->commit();
        echo "เพิ่มข้อมูลผู้ใช้เรียบร้อยแล้ว (ID: " . $conn->lastInsertId() . ")";
    }

} catch (PDOException $e) {
    // 6. หากเกิดข้อผิดพลาดใดๆ ระหว่าง Transaction (เช่น DB ล่ม, Query ผิด)
    //    ให้ "ยกเลิก" Transaction ทั้งหมดทันที
    echo "เกิดข้อผิดพลาดร้ายแรง: " . $e->getMessage();
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
}

$conn = null; // ปิดการเชื่อมต่อ
