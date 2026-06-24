<?php
include('connection.php'); // เชื่อมต่อกับฐานข้อมูล
session_start(); // ใช้ session สำหรับตรวจสอบผู้ใช้ที่ล็อกอิน

// ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
if (!isset($_SESSION['username']) && !isset($_SESSION['permission'])) {
    header("Location: index.php"); // หากไม่ได้ล็อกอิน ให้ไปหน้า login
    exit;
} else {
    // ดึงชื่อผู้ใช้จาก session
    $username = $_SESSION['username'];
    $permission = $_SESSION['permission'];
    if($permission != "admin"){
        header("Location: index.php");
    exit;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $room = mysqli_real_escape_string($con, $_POST['room']);
        $ItemName = mysqli_real_escape_string($con, $_POST['ItemName']);
        $Amount = mysqli_real_escape_string($con, $_POST['Amount']);
        $whereItem = mysqli_real_escape_string($con, $_POST['whereItem']);
        $status = mysqli_real_escape_string($con, $_POST['status']);
        $itemoutstock = mysqli_real_escape_string($con, $_POST['itemoutstock']);
        
        $query = "INSERT INTO $room (ItemName, Amount, whereItem, status, itemoutstock)
        VALUES ('$ItemName', '$Amount', '$whereItem', '$status', '$itemoutstock')";

    if (mysqli_query($con, $query)) {
        $username = $_SESSION['username'];
        $action = "เพิ่มของในสต็อก";
        $details = "ผู้ใช้: $username ฐานข้อมูล: $room ItemName: $ItemName Amount: $Amount whereItem: $whereItem status: $status itemoutstock: $itemoutstock";
        $ipAddress = $_SERVER['REMOTE_ADDR'];
        $date = date('Y-m-d H:i:s');
        $log_query = "INSERT INTO admin_logs (action, username, details, ip_address, action_date) 
                      VALUES ('$action', '$username', '$details', '$ipAddress', '$date')";
        mysqli_query($con, $log_query);


        header("Location: stock.php?success=1");
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
