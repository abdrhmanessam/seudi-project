<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: volunteer_teams.php");
    exit();
}

$id = intval($_GET['id']);

// جلب بيانات الفريق
$stmt = $conn->prepare("SELECT * FROM volunteer_teams WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$team = $stmt->get_result()->fetch_assoc();

if (!$team) {
    echo "الفريق غير موجود.";
    exit();
}

// تعديل بيانات الفريق
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_team'])) {
    $name = $_POST['name'];
    $slogan = $_POST['slogan'];
    $pdf_file = $team['pdf_file'];

    if (!empty($_FILES['pdf_file']['name'])) {
        $pdf_file = 'uploads/' . time() . '_' . basename($_FILES['pdf_file']['name']);
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdf_file);
    }

    $stmt = $conn->prepare("UPDATE volunteer_teams SET name=?, slogan=?, pdf_file=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $slogan, $pdf_file, $id);
    $stmt->execute();
    header("Location: manage_team.php?id=$id");
    exit();
}

// رفع ملفات إضافية
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_files'])) {
    foreach ($_FILES['files']['tmp_name'] as $key => $tmpName) {
        if (!empty($_FILES['files']['name'][$key])) {
            $path = 'uploads/' . time() . '_' . basename($_FILES['files']['name'][$key]);
            move_uploaded_file($tmpName, $path);
            $stmt = $conn->prepare("INSERT INTO volunteer_team_files (team_id, file_path) VALUES (?, ?)");
            $stmt->bind_param("is", $id, $path);
            $stmt->execute();
        }
    }
    header("Location: manage_team.php?id=$id");
    exit();
}

// عرض الملفات الإضافية
$files = $conn->query("SELECT * FROM volunteer_team_files WHERE team_id=$id");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة الفريق</title>
</head>
<body>

<h1>إدارة الفريق: <?php echo htmlspecialchars($team['name']); ?></h1>
<a href="volunteer_teams.php">الرجوع إلى كل الفرق</a>
<hr>

<h2>تعديل بيانات الفريق</h2>
<form method="POST" enctype="multipart/form-data">
    <label>اسم الفريق:</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($team['name']); ?>" required><br><br>


    <label>الشعار (جملة):</label><br>
    <input type="text" name="slogan" value="<?php echo htmlspecialchars($team['slogan']); ?>"><br><br>

    <label>ملف PDF:</label><br>
    <input type="file" name="pdf_file" accept="application/pdf"><br><br>

    <button type="submit" name="update_team">تحديث الفريق</button>
</form>

<hr>

<h2>إضافة ملفات إضافية للفريق</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="files[]" multiple required><br><br>
    <button type="submit" name="add_files">رفع الملفات</button>
</form>

<h3>الملفات الحالية:</h3>
<?php while ($f = $files->fetch_assoc()): ?>
    <a href="<?php echo $f['file_path']; ?>" target="_blank"><?php echo $f['file_path']; ?></a><br>
<?php endwhile; ?>

</body>
</html>
