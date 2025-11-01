<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_video'])) {
    $title = $_POST['title'];
    $youtube_link = $_POST['youtube_link'];
    $stmt = $conn->prepare("INSERT INTO media_event_videos (title, youtube_link) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $youtube_link);
    $stmt->execute();
    header("Location: media_event_videos.php");
    exit();
}

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM media_event_videos WHERE id=" . intval($_GET['delete']));
    header("Location: media_event_videos.php");
    exit();
}

$videos = $conn->query("SELECT * FROM media_event_videos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>من قلب الحدث</title></head>
<body>

<h1>🎥 من قلب الحدث</h1>
<a href="media.php">رجوع</a>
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
<h2>كل الفيديوهات</h2>
<?php while ($v = $videos->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($v['title']); ?></strong><br>
        <a href="<?php echo htmlspecialchars($v['youtube_link']); ?>" target="_blank">مشاهدة</a> |
        <a href="?delete=<?php echo $v['id']; ?>" onclick="return confirm('حذف الفيديو؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
