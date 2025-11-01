<?php
require_once 'config.php';

// ✅ إضافة ألبوم جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_album'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO media_photo_albums (name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $description);
    $stmt->execute();
    header("Location: media_photo_albums.php");
    exit();
}

// ✅ حذف ألبوم
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM media_photo_albums WHERE id=$id");
    header("Location: media_photo_albums.php");
    exit();
}

// ✅ جلب كل الألبومات
$albums = $conn->query("SELECT * FROM media_photo_albums ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>📸 مكتبة الصور</title></head>
<body>

<h1>📸 مكتبة الصور</h1>
<a href="media.php">الرجوع إلى المركز الإعلامي</a>
<hr>

<h2>إضافة ألبوم جديد</h2>
<form method="POST">
    <label>اسم الألبوم:</label><br>
    <input type="text" name="name" required><br><br>
    <label>الوصف:</label><br>
    <textarea name="description"></textarea><br><br>
    <button type="submit" name="add_album">إضافة الألبوم</button>
</form>

<hr>

<h2>الألبومات الحالية</h2>
<?php while ($a = $albums->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($a['name']); ?></strong><br>
        <small><?php echo htmlspecialchars($a['description']); ?></small><br>
        <a href="manage_album.php?id=<?php echo $a['id']; ?>">إدارة الصور</a> |
        <a href="?delete=<?php echo $a['id']; ?>" onclick="return confirm('هل تريد حذف الألبوم؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
