<?php
require_once 'config.php';

$current_id = isset($_GET['section_id']) ? intval($_GET['section_id']) : NULL;
$breadcrumb = [];

// 🧭 تحميل المسار
if ($current_id) {
    $stmt = $conn->prepare("SELECT id, name, parent_id FROM sections WHERE id = ?");
    $stmt->bind_param("i", $current_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $current_section = $result->fetch_assoc();

    if ($current_section) {
        $breadcrumb[] = $current_section;
        $temp_id = $current_section['parent_id'];
        while ($temp_id) {
            $q = $conn->prepare("SELECT id, name, parent_id FROM sections WHERE id = ?");
            $q->bind_param("i", $temp_id);
            $q->execute();
            $r = $q->get_result();
            if ($row = $r->fetch_assoc()) {
                array_unshift($breadcrumb, $row);
                $temp_id = $row['parent_id'];
            } else break;
        }
    }
}

// تحميل الأقسام الفرعية
if ($current_id) {
    $query = $conn->prepare("SELECT * FROM sections WHERE parent_id = ?");
    $query->bind_param("i", $current_id);
} else {
    $query = $conn->prepare("SELECT * FROM sections WHERE parent_id IS NULL");
}
$query->execute();
$subsections = $query->get_result();

// تحميل الملفات
$files = [];
if ($current_id) {
    $f = $conn->prepare("SELECT * FROM section_files WHERE section_id = ?");
    $f->bind_param("i", $current_id);
    $f->execute();
    $files = $f->get_result();
}

// ⬆️ رفع ملفات جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['files'])) {
    foreach ($_FILES['files']['tmp_name'] as $key => $tmpName) {
        if (!empty($_FILES['files']['name'][$key])) {
            $fileName = basename($_FILES['files']['name'][$key]);
            $targetPath = 'uploads/' . time() . '_' . $fileName;
            if (move_uploaded_file($tmpName, $targetPath)) {
                $stmt = $conn->prepare("INSERT INTO section_files (section_id, file_name, file_path, file_type) VALUES (?, ?, ?, 'image')");
                $stmt->bind_param("iss", $current_id, $fileName, $targetPath);
                $stmt->execute();
            }
        }
    }
    header("Location: manage_section.php?section_id=$current_id");
    exit();
}

// 🗑 حذف ملف
if (isset($_GET['delete_file'])) {
    $file_id = intval($_GET['delete_file']);
    $del = $conn->prepare("SELECT file_path FROM section_files WHERE id = ?");
    $del->bind_param("i", $file_id);
    $del->execute();
    $res = $del->get_result()->fetch_assoc();
    if ($res && file_exists($res['file_path'])) unlink($res['file_path']);
    $conn->query("DELETE FROM section_files WHERE id = $file_id");
    header("Location: manage_section.php?section_id=$current_id");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة الملفات</title>
</head>
<body>

<a href="about.php">⬅️ العودة إلى "عن الجمعية"</a>
<h2> إدارة الملفات</h2>

<div>
<?php foreach ($breadcrumb as $b): ?>
    <a href="manage_section.php?section_id=<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></a> >
<?php endforeach; ?>
</div>

<hr>

<?php if ($subsections->num_rows > 0): ?>
<h3>الأقسام الفرعية:</h3>
<ul>
<?php while ($row = $subsections->fetch_assoc()): ?>
    <li><a href="manage_section.php?section_id=<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></a></li>
<?php endwhile; ?>
</ul>

<?php else: ?>
<h3> الملفات في هذا القسم:</h3>
<?php if ($files->num_rows > 0): ?>
    <?php while ($file = $files->fetch_assoc()): ?>
        <div class="file-card">
            <a href="<?= htmlspecialchars($file['file_path']) ?>" target="_blank"><?= htmlspecialchars($file['file_name']) ?></a>
            <a href="?section_id=<?= $current_id ?>&delete_file=<?= $file['id'] ?>" style="color:red;">🗑 حذف</a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>لا توجد ملفات بعد.</p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <h4>رفع ملفات جديدة</h4>
    <input type="file" name="files[]" multiple required><br><br>
    <button type="submit">رفع</button>
</form>

<?php endif; ?>

</body>
</html>
