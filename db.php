<?php
/* 
    Student Name: Zaki Atef Abu Zarqa
    University ID: 1320233109
    Course: Web Development 1 - Student Management System (db.php)
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$dbname = 'student_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}

function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function display_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        $bg_color = ($flash['type'] === 'success') ? '#4caf50' : '#f44336';
        echo '<div style="background: ' . $bg_color . '; color: #ffffff; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">' 
             . htmlspecialchars($flash['message']) . 
             '</div>';
        unset($_SESSION['flash']);
    }
}