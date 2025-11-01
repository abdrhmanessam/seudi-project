<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: media_photo_albums.php");
    exit();
}

$album_id = intval($_GET['id']);

// ✅ جلب الألبوم
$stmt = $conn->prepare("SELECT * FROM media_photo_albums WHERE id=?");
$stmt->bind_param("i", $album_id);
$stmt->execute();
$album = $stmt->get_result()->fetch_assoc();

if (!$album) {
    echo "الألبوم غير موجود.";
    exit();
}

// ✅ رفع صور جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_images'])) {
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        if (!empty($_FILES['images']['name'][$key])) {
            $path = 'uploads/' . time() . '_' . basename($_FILES['images']['name'][$key]);
            move_uploaded_file($tmpName, $path);
            $stmt = $conn->prepare("INSERT INTO media_album_images (album_id, image_path) VALUES (?, ?)");
            $stmt->bind_param("is", $album_id, $path);
            $stmt->execute();
        }
    }
    header("Location: manage_album.php?id=$album_id");
    exit();
}

// ✅ حذف صورة
if (isset($_GET['delete_image'])) {
    $id = intval($_GET['delete_image']);
    $conn->query("DELETE FROM media_album_images WHERE id=$id");
    header("Location: manage_album.php?id=$album_id");
    exit();
}

// ✅ جلب الصور
$images = $conn->query("SELECT * FROM media_album_images WHERE album_id=$album_id");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>إدارة الألبوم</title></head>
<body>

<h1>إدارة ألبوم: <?php echo htmlspecialchars($album['name']); ?></h1>
<a href="media_photo_albums.php">الرجوع للألبومات</a>
<hr>

<h2>رفع صور جديدة</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="images[]" multiple required><br><br>
    <button type="submit" name="add_images">رفع الصور</button>
</form>

<hr>

<h2>الصور الحالية</h2>
<?php while ($img = $images->fetch_assoc()): ?>
    <div>
        <a href="<?php echo $img['image_path']; ?>" target="_blank"><?php echo $img['image_path']; ?></a> |
        <a href="?id=<?php echo $album_id; ?>&delete_image=<?php echo $img['id']; ?>" onclick="return confirm('هل تريد حذف هذه الصورة؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
