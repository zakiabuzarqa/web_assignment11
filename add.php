<?php
/* 
    Student Name: Zaki Atef Abu Zarqa
    University ID: 1320233109
    Course: Web Development 1 - Student Management System (add.php)
*/
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $major = trim($_POST['major'] ?? '');
    $gpa = filter_var($_POST['gpa'] ?? '', FILTER_VALIDATE_FLOAT);

    if (empty($name) || empty($email) || empty($major) || $gpa === false || $gpa < 0 || $gpa > 4.0) {
        $error = 'يرجى تعبئة كافة الحقول وتحديد المعدل التراكمي بين 0 و 4.0.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO students (name, email, major, gpa) VALUES (:name, :email, :major, :gpa)");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':major' => $major,
                ':gpa' => $gpa
            ]);

            set_flash('success', 'تمت إضافة الطالب بنجاح!');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'البريد الإلكتروني مُسجل بالفعل لطالب آخر.';
            } else {
                $error = 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة طالب جديد</title>
    <style>
        body { background: #0f0f1a; color: #e0e0e0; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 25px 5%; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .header h1 { margin: 0; color: #ce93d8; font-size: 1.8rem; }
        .container { max-width: 600px; margin: 40px auto; padding: 30px; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px solid rgba(255,255,255,0.08); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #ce93d8; font-weight: 500; }
        .form-control { width: 100%; padding: 12px 16px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: #e0e0e0; box-sizing: border-box; font-size: 1rem; }
        .form-control:focus { outline: none; border-color: #ce93d8; }
        .btn { background: #ce93d8; color: #1a1a2e; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; width: 100%; font-size: 1rem; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #e0e0e0; margin-top: 10px; display: block; text-align: center; }
        .error-alert { background: #f44336; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <header class="header">
        <h1>إضافة طالب جديد</h1>
    </header>

    <main class="container">
        <?php if ($error): ?>
            <div class="error-alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="add.php">
            <div class="form-group">
                <label for="name">الاسم الكامل</label>
                <input type="text" id="name" name="name" class="form-control" required placeholder="أدخل اسم الطالب">
            </div>

            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="example@domain.com">
            </div>

            <div class="form-group">
                <label for="major">التخصص الأكاديمي</label>
                <input type="text" id="major" name="major" class="form-control" required placeholder="مثال: هندسة الحاسوب">
            </div>

            <div class="form-group">
                <label for="gpa">المعدل التراكمي (GPA من 0 إلى 4.0)</label>
                <input type="number" step="0.01" min="0" max="4.0" id="gpa" name="gpa" class="form-control" required placeholder="3.75">
            </div>

            <button type="submit" class="btn">حفظ بيانات الطالب</button>
            <a href="index.php" class="btn btn-secondary">إلغاء والعودة</a>
        </form>
    </main>

</body>
</html>