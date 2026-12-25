<?php
/* 
    Student Name: Zaki Atef Abu Zarqa
    University ID: 1320233109
    Course: Web Development 1 - Student Management System (delete.php)
*/
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', 'الطالب المراد حذفه غير موجود.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete_stmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
    $delete_stmt->execute([':id' => $id]);

    set_flash('success', 'تم حذف الطالب بنجاح.');
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد حذف الطالب</title>
    <style>
        body { background: #0f0f1a; color: #e0e0e0; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 25px 5%; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .header h1 { margin: 0; color: #f44336; font-size: 1.8rem; }
        .container { max-width: 500px; margin: 50px auto; padding: 35px; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px solid rgba(255,255,255,0.08); text-align: center; }
        .btn { background: #f44336; color: #ffffff; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; width: 100%; font-size: 1rem; margin-top: 15px; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #e0e0e0; display: block; margin-top: 10px; }
    </style>
</head>
<body>

    <header class="header">
        <h1>تأكيد عملية الحذف</h1>
    </header>

    <main class="container">
        <h3>هل أنت تأكد من رغبتك في حذف الطالب التالي؟</h3>
        <p style="font-size: 1.2rem; color: #ce93d8; margin: 20px 0;">
            <strong><?= htmlspecialchars($student['name']) ?></strong> (<?= htmlspecialchars($student['email']) ?>)
        </p>
        <p style="color: #999; font-size: 0.9rem;">تنبيه: هذا الإجراء نهائي ولا يمكن التراجع عنه.</p>

        <form method="POST" action="delete.php?id=<?= $id ?>">
            <button type="submit" class="btn">نعم، قم بالحذف النهائي</button>
            <a href="index.php" class="btn btn-secondary">إلغاء والعودة للقائمة</a>
        </form>
    </main>

</body>
</html>