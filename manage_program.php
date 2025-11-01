<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: programs.php");
    exit();
}

$id = intval($_GET['id']);

// جلب بيانات البرنامج
$stmt = $conn->prepare("SELECT * FROM programs WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$program = $stmt->get_result()->fetch_assoc();

if (!$program) {
    echo "البرنامج غير موجود.";
    exit();
}

// تعديل البرنامج
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_program'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'] ?: NULL;
    $start_date = $_POST['start_date'] ?: NULL;
    $end_date = $_POST['end_date'] ?: NULL;

    $main_image = $program['main_image'];
    if (!empty($_FILES['main_image']['name'])) {
        $main_image = 'uploads/' . time() . '_' . basename($_FILES['main_image']['name']);
        move_uploaded_file($_FILES['main_image']['tmp_name'], $main_image);
    }

    $pdf_file = $program['pdf_file'];
    if (!empty($_FILES['pdf_file']['name'])) {
        $pdf_file = 'uploads/' . time() . '_' . basename($_FILES['pdf_file']['name']);
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdf_file);
    }

    $stmt = $conn->prepare("UPDATE programs SET title=?, description=?, link=?, start_date=?, end_date=?, main_image=?, pdf_file=? WHERE id=?");
    $stmt->bind_param("sssssssi", $title, $description, $link, $start_date, $end_date, $main_image, $pdf_file, $id);
    $stmt->execute();
    header("Location: manage_program.php?id=$id");
    exit();
}

// إضافة ملفات إضافية
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_files'])) {
    foreach ($_FILES['files']['tmp_name'] as $key => $tmpName) {
        if (!empty($_FILES['files']['name'][$key])) {
            $path = 'uploads/' . time() . '_' . basename($_FILES['files']['name'][$key]);
            move_uploaded_file($tmpName, $path);
            $stmt = $conn->prepare("INSERT INTO program_images (program_id, image_path) VALUES (?, ?)");
            $stmt->bind_param("is", $id, $path);
            $stmt->execute();
        }
    }
    header("Location: manage_program.php?id=$id");
    exit();
}

// جلب الملفات الإضافية
$extra = $conn->query("SELECT * FROM program_images WHERE program_id=$id");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة البرنامج</title>
</head>
<body>

<h1>إدارة البرنامج: <?php echo htmlspecialchars($program['title']); ?></h1>
<a href="programs.php">الرجوع إلى البرامج</a>
<hr>

<h2>تعديل تفاصيل البرنامج</h2>
<form method="POST" enctype="multipart/form-data">
    <label>اسم البرنامج:</label><br>
    <input type="text" name="title" value="<?php echo htmlspecialchars($program['title']); ?>" required><br><br>

    <label>الوصف:</label><br>
    <textarea name="description" rows="3"><?php echo htmlspecialchars($program['description']); ?></textarea><br><br>

    <label>الرابط:</label><br>
    <input type="text" name="link" value="<?php echo htmlspecialchars($program['link']); ?>"><br><br>

    <label>تاريخ البداية:</label>
    <input type="date" name="start_date" value="<?php echo htmlspecialchars($program['start_date']); ?>">
    <label>تاريخ النهاية:</label>
    <input type="date" name="end_date" value="<?php echo htmlspecialchars($program['end_date']); ?>"><br><br>

    <label>الصورة الرئيسية:</label><br>
    <input type="file" name="main_image"><br><br>

    <label>ملف PDF:</label><br>
    <input type="file" name="pdf_file" accept="application/pdf"><br><br>

    <button type="submit" name="update_program">تحديث البرنامج</button>
</form>

<hr>

<h2>إضافة صور أو ملفات إضافية</h2>
<form method="POST" enctype="multipart/form-data">
    <label>اختر الملفات:</label><br>
    <input type="file" name="files[]" multiple required><br><br>
    <button type="submit" name="add_files">رفع الملفات</button>
</form>

<h3>الملفات الحالية:</h3>
<?php while ($img = $extra->fetch_assoc()): ?>
    <a href="<?php echo $img['image_path']; ?>" target="_blank"><?php echo $img['image_path']; ?></a><br>
<?php endwhile; ?>

<?php if ($program['pdf_file']): ?>
    <hr>
    <h3>ملف PDF الرئيسي:</h3>
    <a href="<?php echo $program['pdf_file']; ?>" target="_blank">عرض PDF</a>
<?php endif; ?>

</body>
</html>
