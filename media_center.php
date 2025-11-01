<?php
require_once 'config.php';

// ✅ إضافة سكشن جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_section'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO media_center_sections (name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $description);
    $stmt->execute();

    header("Location: media_center.php");
    exit();
}

// ✅ حذف سكشن
if (isset($_GET['delete_section'])) {
    $id = intval($_GET['delete_section']);
    $conn->query("DELETE FROM media_center_sections WHERE id=$id");
    header("Location: media_center.php");
    exit();
}

// ✅ جلب كل السكاشن
$sections = $conn->query("SELECT * FROM media_center_sections ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>المركز الإعلامي</title>
</head>
<body>

<h1>المركز الإعلامي</h1>
<a href="dashboard.php">الرجوع للوحة التحكم</a>
<hr>

<h2>إضافة سكشن جديد</h2>
<form method="POST">
    <label>اسم السكشن:</label><br>
    <input type="text" name="name" required><br><br>

    <label>الوصف:</label><br>
    <textarea name="description" rows="3"></textarea><br><br>

    <button type="submit" name="add_section">إضافة السكشن</button>
</form>

<hr>

<h2>السكاشن الحالية</h2>
<?php while ($s = $sections->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($s['name']); ?></strong><br>
        <small><?php echo htmlspecialchars($s['description']); ?></small><br>
        <a href="manage_media_section.php?id=<?php echo $s['id']; ?>">إدارة السكشن</a> |
        <a href="?delete_section=<?php echo $s['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
