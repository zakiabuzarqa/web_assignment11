
<?php
/* 
    Student Name: Zaki Atef Abu Zarqa
    University ID: 1320233109
    Course: Web Development 1 - Student Management System (search.php)
*/
require_once 'db.php';

$query = trim($_GET['q'] ?? '');
$results = [];

if (!empty($query)) {
    $search_term = "%$query%";
    $stmt = $pdo->prepare("SELECT * FROM students WHERE name LIKE :q OR email LIKE :q OR major LIKE :q ORDER BY id DESC");
    $stmt->execute([':q' => $search_term]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>البحث عن طالب</title>
    <style>
        body { background: #0f0f1a; color: #e0e0e0; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 25px 5%; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .header h1 { margin: 0; color: #ce93d8; font-size: 1.8rem; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .search-box { display: flex; gap: 10px; margin-bottom: 30px; }
        .form-control { flex: 1; padding: 12px 16px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: #e0e0e0; font-size: 1rem; }
        .btn { background: #ce93d8; color: #1a1a2e; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #e0e0e0; }
        table { width: 100%; border-collapse: collapse; background: rgba(255,255,255,0.02); border-radius: 8px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08); }
        th, td { padding: 14px 18px; text-align: right; border-bottom: 1px solid rgba(255,255,255,0.08); }
        th { background: rgba(255,255,255,0.05); color: #ce93d8; font-weight: 600; }
        tr:hover { background: rgba(255,255,255,0.03); }
    </style>
</head>
<body>

    <header class="header">
        <h1>البحث في قاعدة بيانات الطلاب</h1>
        <a href="index.php" class="btn btn-secondary">العودة للرئيسية</a>
    </header>

    <main class="container">
        <form method="GET" action="search.php" class="search-box">
            <input type="text" name="q" class="form-control" placeholder="ابحث باستخدام الاسم، البريد الإلكتروني، أو التخصص..." value="<?= htmlspecialchars($query) ?>" required>
            <button type="submit" class="btn">بحث</button>
        </form>

        <?php if (!empty($query)): ?>
            <h2>نتائج البحث عن: "<span style="color: #ce93d8;"><?= htmlspecialchars($query) ?></span>" (<?= count($results) ?> طالب)</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم الكامل</th>
                        <th>البريد الإلكتروني</th>
                        <th>التخصص</th>
                        <th>المعدل (GPA)</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($results) > 0): ?>
                        <?php foreach ($results as $student): ?>
                            <tr>
                                <td><?= $student['id'] ?></td>
                                <td><?= htmlspecialchars($student['name']) ?></td>
                                <td><?= htmlspecialchars($student['email']) ?></td>
                                <td><?= htmlspecialchars($student['major']) ?></td>
                                <td><strong style="color: #ce93d8;"><?= number_format($student['gpa'], 2) ?></strong></td>
                                <td>
                                    <a href="edit.php?id=<?= $student['id'] ?>" class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.85rem;">تعديل</a>
                                    <a href="delete.php?id=<?= $student['id'] ?>" class="btn" style="background: #f44336; color: white; padding: 5px 12px; font-size: 0.85rem;">حذف</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #999;">لم يتم العثور على أي نتائج تطابق عملية البحث.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

</body>
</html>