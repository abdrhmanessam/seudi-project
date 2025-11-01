<?php
require_once 'config.php';

// ✅ إضافة فيديو جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_video'])) {
    $title = $_POST['title'];
    $youtube_link = $_POST['youtube_link'];

    $stmt = $conn->prepare("INSERT INTO media_library_videos (title, youtube_link) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $youtube_link);
    $stmt->execute();
    header("Location: media_library_videos.php");
    exit();
}

// ✅ حذف فيديو
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM media_library_videos WHERE id=$id");
    header("Location: media_library_videos.php");
    exit();
}

// ✅ جلب الفيديوهات
$videos = $conn->query("SELECT * FROM media_library_videos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>🎞 مكتبة الفيديو</title></head>
<body>

<h1>🎞 مكتبة الفيديو</h1>
<a href="media.php">الرجوع إلى المركز الإعلامي</a>
<hr>

<h2>إضافة فيديو جديد</h2>
<form method="POST">
    <label>العنوان:</label><br>
    <input type="text" name="title" required><br><br>
    <label>رابط يوتيوب:</label><br>
    <input type="text" name="youtube_link" required><br><br>
    <button type="submit" name="add_video">إضافة</button>
</form>

<hr>

<h2>الفيديوهات الحالية</h2>
<?php while ($v = $videos->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($v['title']); ?></strong><br>
        <a href="<?php echo htmlspecialchars($v['youtube_link']); ?>" target="_blank">مشاهدة</a> |
        <a href="?delete=<?php echo $v['id']; ?>" onclick="return confirm('هل تريد حذف هذا الفيديو؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
