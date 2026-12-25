<?php
/* 
    Student Name: Zaki Atef Abu Zarqa
    University ID: 1320233109
    Course: Web Development 1 - Student Management System (index.php)
*/
require_once 'db.php';

$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$total_stmt = $pdo->query("SELECT COUNT(*) FROM students");
$total_students = $total_stmt->fetchColumn();
$total_pages = ceil($total_students / $limit);

$stmt = $pdo->prepare("SELECT * FROM students ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الطلاب - الرئيسية</title>
    <style>
        body { background: #0f0f1a; color: #e0e0e0; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 25px 5%; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .header h1 { margin: 0; color: #ce93d8; font-size: 1.8rem; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .actions-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { background: #ce93d8; color: #1a1a2e; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; display: inline-block; }
        .btn-danger { background: #f44336; color: #ffffff; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #e0e0e0; }
        table { width: 100%; border-collapse: collapse; background: rgba(255,255,255,0.02); border-radius: 8px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08); }
        th, td { padding: 14px 18px; text-align: right; border-bottom: 1px solid rgba(255,255,255,0.08); }
        th { background: rgba(255,255,255,0.05); color: #ce93d8; font-weight: 600; }
        tr:hover { background: rgba(255,255,255,0.03); }
        .pagination { display: flex; justify-content: center; gap: 8px; margin-top: 25px; }
        .pagination a, .pagination span { padding: 8px 14px; background: rgba(255,255,255,0.05); color: #e0e0e0; text-decoration: none; border-radius: 6px; border: 1px solid rgba(255,255,255,0.08); }
        .pagination .active { background: #ce93d8; color: #1a1a2e; font-weight: bold; }
    </style>
</head>
<body>

    <header class="header">
        <h1>نظام إدارة الطلاب</h1>
        <div>
            <a href="search.php" class="btn btn-secondary">البحث عن طالب</a>
            <a href="add.php" class="btn">إضافة طالب جديد +</a>
        </div>
    </header>

    <main class="container">
        <?php display_flash(); ?>

        <div class="actions-bar">
            <h2>قائمة الطلاب المسجلين (الإجمالي: <?= $total_students ?>)</h2>
        </div>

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
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= $student['id'] ?></td>
                            <td><?= htmlspecialchars($student['name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= htmlspecialchars($student['major']) ?></td>
                            <td><strong style="color: #ce93d8;"><?= number_format($student['gpa'], 2) ?></strong></td>
                            <td>
                                <a href="edit.php?id=<?= $student['id'] ?>" class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.85rem;">تعديل</a>
                                <a href="delete.php?id=<?= $student['id'] ?>" class="btn btn-danger" style="padding: 5px 12px; font-size: 0.85rem;">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999;">لا يوجد طلاب مسجلون حالياً.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="index.php?page=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>