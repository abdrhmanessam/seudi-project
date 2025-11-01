<?php
require_once 'config.php';

// ✅ إضافة خبر جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_news'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $image_path = null;

    if (!empty($_FILES['image']['name'])) {
        $image_path = 'uploads/' . time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $stmt = $conn->prepare("INSERT INTO media_news (title, description, image_path) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $image_path);
    $stmt->execute();
    header("Location: media_news.php");
    exit();
}

// ✅ حذف خبر
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM media_news WHERE id=$id");
    header("Location: media_news.php");
    exit();
}

// ✅ جلب الأخبار
$news = $conn->query("SELECT * FROM media_news ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>الأخبار</title></head>
<body>

<h1>📰 إدارة الأخبار</h1>
<a href="media.php">الرجوع للمركز الإعلامي</a>
<hr>

<h2>إضافة خبر جديد</h2>
<form method="POST" enctype="multipart/form-data">
    <label>العنوان:</label><br>
    <input type="text" name="title" required><br><br>

    <label>الوصف:</label><br>
    <textarea name="description" rows="4"></textarea><br><br>

    <label>الصورة:</label><br>
    <input type="file" name="image"><br><br>

    <button type="submit" name="add_news">إضافة الخبر</button>
</form>

<hr>
<h2>كل الأخبار</h2>

<?php while ($n = $news->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($n['title']); ?></strong><br>
        <small><?php echo htmlspecialchars($n['description']); ?></small><br>
        <?php if ($n['image_path']): ?>
            <a href="<?php echo $n['image_path']; ?>" target="_blank">عرض الصورة</a><br>
        <?php endif; ?>
        <a href="manage_news.php?id=<?php echo $n['id']; ?>">تعديل</a> |
        <a href="?delete=<?php echo $n['id']; ?>" onclick="return confirm('حذف هذا الخبر؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
