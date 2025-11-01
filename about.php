<?php
require_once 'config.php';

// تحميل الأقسام
$sections = $conn->query("SELECT * FROM sections WHERE parent_id IS NULL");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>عن الجمعية</title>

</head>
<body>
<header>🏛️ عن الجمعية</header>
<div class="container">
<a href="dashboard.php" class="back">⬅️ العودة للوحة التحكم</a>
<h2>الأقسام الرئيسية</h2>
<hr>

<?php while ($s = $sections->fetch_assoc()): ?>
<div class="card">
    <strong><?= htmlspecialchars($s['name']) ?></strong><br>
    <small>تاريخ الإنشاء: <?= $s['created_at'] ?></small><br><br>
<a href="manage_section.php?section_id=<?= $s['id'] ?>"> إدارة الملفات</a>
</div>
<?php endwhile; ?>
</div>
</body>
</html>
