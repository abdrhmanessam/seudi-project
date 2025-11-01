<?php
require_once 'config.php';

// إضافة فريق جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_team'])) {
    $name = $_POST['name'];
    $slogan = $_POST['slogan'];
    $pdf_file = NULL;

    if (!empty($_FILES['pdf_file']['name'])) {
        $pdf_file = 'uploads/' . time() . '_' . basename($_FILES['pdf_file']['name']);
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdf_file);
    }

    $stmt = $conn->prepare("INSERT INTO volunteer_teams (name, slogan, pdf_file) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $slogan, $pdf_file);
    $stmt->execute();
    header("Location: volunteer_teams.php");
    exit();
}

// حذف فريق
if (isset($_GET['delete_team'])) {
    $conn->query("DELETE FROM volunteer_teams WHERE id=" . intval($_GET['delete_team']));
    header("Location: volunteer_teams.php");
    exit();
}

// جلب كل الفرق
$teams = $conn->query("SELECT * FROM volunteer_teams ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الفرق التطوعية</title>
</head>
<body>

<h1>الفرق التطوعية</h1>
<a href="dashboard.php">الرجوع للوحة التحكم</a>
<hr>

<h2>إضافة فريق تطوعي جديد</h2>
<form method="POST" enctype="multipart/form-data">
    <label>اسم الفريق:</label><br>
    <input type="text" name="name" required><br><br>

    <label>الشعار (جملة):</label><br>
    <input type="text" name="slogan"><br><br>

    <label>ملف PDF (اختياري):</label><br>
    <input type="file" name="pdf_file" accept="application/pdf"><br><br>

    <button type="submit" name="add_team">إضافة الفريق</button>
</form>

<hr>

<h2>كل الفرق التطوعية</h2>
<?php while ($t = $teams->fetch_assoc()): ?>
    <div>
        <strong><?php echo htmlspecialchars($t['name']); ?></strong><br>
        <em><?php echo htmlspecialchars($t['slogan']); ?></em><br>
        <?php if ($t['pdf_file']): ?>
            <a href="<?php echo $t['pdf_file']; ?>" target="_blank">عرض PDF</a><br>
        <?php endif; ?>
        <a href="manage_team.php?id=<?php echo $t['id']; ?>">إدارة الفريق</a> |
        <a href="?delete_team=<?php echo $t['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
    </div>
    <hr>
<?php endwhile; ?>

</body>
</html>
