<?php
require_once 'config.php';

if (!isset($_GET['id'])) { header("Location: media_news.php"); exit(); }

$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM media_news WHERE id=$id");
$news = $res->fetch_assoc();

if (!$news) { echo "الخبر غير موجود."; exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $image_path = $news['image_path'];

    if (!empty($_FILES['image']['name'])) {
        $image_path = 'uploads/' . time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $stmt = $conn->prepare("UPDATE media_news SET title=?, description=?, image_path=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $description, $image_path, $id);
    $stmt->execute();

    header("Location: media_news.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>تعديل الخبر</title></head>
<body>
<h1>تعديل الخبر</h1>
<a href="media_news.php">الرجوع</a>
<hr>

<form method="POST" enctype="multipart/form-data">
    <label>العنوان:</label><br>
    <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required><br><br>
    <label>الوصف:</label><br>
    <textarea name="description" rows="4"><?php echo htmlspecialchars($news['description']); ?></textarea><br><br>
    <label>الصورة:</label><br>
    <input type="file" name="image"><br><br>
    <button type="submit">تحديث</button>
</form>

</body>
</html>
