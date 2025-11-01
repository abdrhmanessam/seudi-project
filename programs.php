<?php
require_once 'config.php';

// إضافة برنامج جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_program'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'] ?: NULL;
    $start_date = $_POST['start_date'] ?: NULL;
    $end_date = $_POST['end_date'] ?: NULL;

    $main_image = NULL;
    if (!empty($_FILES['main_image']['name'])) {
        $main_image = 'uploads/' . time() . '_' . basename($_FILES['main_image']['name']);
        move_uploaded_file($_FILES['main_image']['tmp_name'], $main_image);
    }

    $stmt = $conn->prepare("INSERT INTO programs (title, description, link, start_date, end_date, main_image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $title, $description, $link, $start_date, $end_date, $main_image);
    $stmt->execute();
    header("Location: programs.php");
    exit();
}

// حذف برنامج
if (isset($_GET['delete_program'])) {
    $conn->query("DELETE FROM programs WHERE id=" . intval($_GET['delete_program']));
    header("Location: programs.php");
    exit();
}

// جلب كل البرامج
$programs = $conn->query("SELECT * FROM programs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>البرامج</title>
</head>
<body>

<h1>البرامج</h1>
<a href="dashboard.php">الرجوع للوحة التحكم</a>
<hr>

<h2>إضافة برنامج جديد</h2>
<form method="POST" enctype="multipart/form-data">
    <label>اسم البرنامج:</label><br>
    <input type="text" name="title" required><br><br>

    <label>الوصف:</label><br>
    <textarea name="description" rows="3"></textarea><br><br>

    <label>الرابط:</label><br>
    <input type="text" name="link"><br><br>

    <label>تاريخ البداية:</label>
    <input type="date" name="start_date">
    <label>تاريخ النهاية:</label>
    <input type="date" name="end_date"><br><br>

    <label>الصورة الرئيسية:</label>
    <input type="file" name="main_image"><br><br>

    <button type="submit" name="add_program">إضافة البرنامج</button>
</form>

<hr>

<h2>البرامج الحالية</h2>
<?php while ($p = $programs->fetch_assoc()): ?>
    <div>
        <strong>البرنامج:</strong> <?php echo htmlspecialchars($p['title']); ?><br>
        <strong>الفترة:</strong> <?php echo htmlspecialchars($p['start_date']); ?> - <?php echo htmlspecialchars($p['end_date']); ?><br>
        <?php if ($p['main_image']): ?>
            <a href="<?php echo $p['main_image']; ?>" target="_blank">عرض الصورة</a><br>
        <?php endif; ?>
        <a href="manage_program.php?id=<?php echo $p['id']; ?>">إدارة البرنامج</a> |
        <a href="?delete_program=<?php echo $p['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
