<?php
require_once 'config.php';

$section_id = isset($_GET['section_id']) ? intval($_GET['section_id']) : 0;
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $section_id = intval($_POST['section_id']);
    $upload_dir = "uploads/";
    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);

    foreach ($_FILES['files']['name'] as $key => $filename) {
        $tmp_name = $_FILES['files']['tmp_name'][$key];
        $path = $upload_dir . basename($filename);
        move_uploaded_file($tmp_name, $path);

        $type = (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) == 'pdf') ? 'pdf' : 'image';
        $stmt = $conn->prepare("INSERT INTO section_files (section_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $section_id, $filename, $path, $type);
        $stmt->execute();
    }
    $msg = "تم رفع الملفات بنجاح.";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>رفع الملفات</title>
</head>
<body>

<h2>رفع ملفات للقسم</h2>

<?php if ($msg): ?>
    <p><?= $msg ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="section_id" value="<?= $section_id ?>">
    <label>اختر الملفات (صور أو PDF):</label><br>
    <input type="file" name="files[]" multiple required><br><br>
    <input type="submit" value="رفع">
</form>

<p><a href="dashboard.php?section_id=<?= $section_id ?>">العودة إلى الصفحة السابقة</a></p>

</body>
</html>
