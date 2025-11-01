<?php
require_once 'config.php';

// ✅ إضافة شريك جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_partner'])) {
    $name = $_POST['name'];
    $image_path = null;

    if (!empty($_FILES['image']['name'])) {
        $image_path = 'uploads/' . time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $stmt = $conn->prepare("INSERT INTO media_partners (name, image_path) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $image_path);
    $stmt->execute();
    header("Location: media_partners.php");
    exit();
}

// ✅ حذف شريك
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM media_partners WHERE id=$id");
    header("Location: media_partners.php");
    exit();
}

// ✅ جلب الشركاء
$partners = $conn->query("SELECT * FROM media_partners ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>🤝 أسماء الشركاء</title></head>
<body>

<h1>🤝 أسماء الشركاء</h1>
<a href="media.php">الرجوع إلى المركز الإعلامي</a>
<hr>

<h2>إضافة شريك جديد</h2>
<form method="POST" enctype="multipart/form-data">
    <label>اسم الشريك:</label><br>
    <input type="text" name="name" required><br><br>
    <label>الصورة:</label><br>
    <input type="file" name="image"><br><br>
    <button type="submit" name="add_partner">إضافة</button>
</form>

<hr>

<h2>الشركاء الحاليين</h2>
<?php while ($p = $partners->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($p['name']); ?></strong><br>
        <?php if ($p['image_path']): ?>
            <a href="<?php echo $p['image_path']; ?>" target="_blank">عرض الصورة</a><br>
        <?php endif; ?>
        <a href="?delete=<?php echo $p['id']; ?>" onclick="return confirm('هل تريد حذف هذا الشريك؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
