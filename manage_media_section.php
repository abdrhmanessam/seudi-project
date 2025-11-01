<?php
require_once 'config.php';

// ✅ تأكد إن فيه سكشن محدد
if (!isset($_GET['id'])) {
    header("Location: media_center.php");
    exit();
}

$section_id = intval($_GET['id']);

// ✅ جلب بيانات السكشن
$stmt = $conn->prepare("SELECT * FROM media_center_sections WHERE id=?");
$stmt->bind_param("i", $section_id);
$stmt->execute();
$section = $stmt->get_result()->fetch_assoc();

if (!$section) {
    echo "السكشن غير موجود.";
    exit();
}

// ✅ إضافة مادة جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_material'])) {
    $title = $_POST['title'];
    $type = $_POST['type'];
    $file_path = NULL;
    $external_link = NULL;

    // لو النوع صورة أو PDF أو فيديو، هيترفع فايل
    if (in_array($type, ['image', 'pdf', 'video']) && !empty($_FILES['file']['name'])) {
        $file_path = 'uploads/' . time() . '_' . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], $file_path);
    }

    // لو النوع لينك
    if ($type === 'link') {
        $external_link = $_POST['external_link'] ?? NULL;
    }

    $stmt = $conn->prepare("INSERT INTO media_center_materials (section_id, title, type, file_path, external_link) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $section_id, $title, $type, $file_path, $external_link);
    $stmt->execute();

    header("Location: manage_media_section.php?id=$section_id");
    exit();
}

// ✅ حذف مادة
if (isset($_GET['delete_material'])) {
    $mat_id = intval($_GET['delete_material']);
    $conn->query("DELETE FROM media_center_materials WHERE id=$mat_id");
    header("Location: manage_media_section.php?id=$section_id");
    exit();
}

// ✅ جلب المواد الخاصة بالسكشن
$materials = $conn->query("SELECT * FROM media_center_materials WHERE section_id=$section_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة سكشن: <?php echo htmlspecialchars($section['name']); ?></title>
</head>
<body>

<h1>إدارة سكشن: <?php echo htmlspecialchars($section['name']); ?></h1>
<a href="media_center.php">الرجوع إلى المركز الإعلامي</a>
<hr>

<h2>إضافة مادة جديدة</h2>
<form method="POST" enctype="multipart/form-data">
    <label>عنوان المادة:</label><br>
    <input type="text" name="title" required><br><br>

    <label>النوع:</label><br>
    <select name="type" required>
        <option value="">-- اختر النوع --</option>
        <option value="image">صورة</option>
        <option value="pdf">ملف PDF</option>
        <option value="video">فيديو</option>
        <option value="link">رابط خارجي</option>
    </select><br><br>

    <div>
        <label>ملف:</label>
        <input type="file" name="file">
    </div>

    <div>
        <label>أو رابط خارجي:</label>
        <input type="text" name="external_link" placeholder="https://...">
    </div><br>

    <button type="submit" name="add_material">إضافة المادة</button>
</form>

<hr>

<h2>المواد الموجودة</h2>
<?php while ($m = $materials->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($m['title']); ?></strong> (<?php echo $m['type']; ?>)<br>
        <?php if ($m['type'] === 'link'): ?>
            <a href="<?php echo $m['external_link']; ?>" target="_blank"><?php echo $m['external_link']; ?></a>
        <?php elseif ($m['file_path']): ?>
            <a href="<?php echo $m['file_path']; ?>" target="_blank">عرض الملف</a>
        <?php endif; ?>
        <br>
        <a href="?id=<?php echo $section_id; ?>&delete_material=<?php echo $m['id']; ?>" onclick="return confirm('هل تريد حذف هذه المادة؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
