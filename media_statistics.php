<?php
require_once 'config.php';

// ✅ إضافة إحصائية
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_stat'])) {
    $title = $_POST['title'];
    $file_type = $_POST['file_type'];
    $file_path = null;

    if (!empty($_FILES['file']['name'])) {
        $file_path = 'uploads/' . time() . '_' . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], $file_path);
    }

    $stmt = $conn->prepare("INSERT INTO media_statistics (title, file_path, file_type) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $file_path, $file_type);
    $stmt->execute();
    header("Location: media_statistics.php");
    exit();
}

// ✅ حذف إحصائية
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM media_statistics WHERE id=$id");
    header("Location: media_statistics.php");
    exit();
}

// ✅ جلب الإحصائيات
$stats = $conn->query("SELECT * FROM media_statistics ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>📊 الإحصائيات</title></head>
<body>

<h1>📊 الإحصائيات</h1>
<a href="media.php">الرجوع إلى المركز الإعلامي</a>
<hr>

<h2>إضافة إحصائية جديدة</h2>
<form method="POST" enctype="multipart/form-data">
    <label>العنوان:</label><br>
    <input type="text" name="title"><br><br>
    <label>النوع:</label>
    <select name="file_type" required>
        <option value="image">صورة</option>
        <option value="pdf">PDF</option>
    </select><br><br>
    <label>الملف:</label><br>
    <input type="file" name="file" required><br><br>
    <button type="submit" name="add_stat">إضافة</button>
</form>

<hr>

<h2>الإحصائيات الحالية</h2>
<?php while ($s = $stats->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($s['title']); ?></strong><br>
        <a href="<?php echo $s['file_path']; ?>" target="_blank">عرض الملف</a> |
        <a href="?delete=<?php echo $s['id']; ?>" onclick="return confirm('هل تريد حذف هذا الملف؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
