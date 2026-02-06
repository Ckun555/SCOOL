<?php
include 'config.php';
session_start();

if ($_SESSION['role'] != 'teacher') {
    die("หน้านี้สำหรับครูเท่านั้น");
}

if (isset($_POST['create'])) {
    $subject_id = $_POST['subject_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $type = $_POST['type'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $due_date = $_POST['due_date'];

    $attachment = "";
    if (!empty($_FILES["attachment"]["name"])) {
        $target_dir = "uploads/questions/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $attachment = $target_dir . time() . "_" . basename($_FILES["attachment"]["name"]);
        move_uploaded_file($_FILES["attachment"]["tmp_name"], $attachment);
    }

    $sql = "INSERT INTO assignments 
            (subject_id, title, type, description, attachment_link, due_date)
            VALUES ('$subject_id', '$title', '$type', '$description', '$attachment', '$due_date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('ประกาศสำเร็จ!'); window.location='admin_menu.php';</script>";
    }
}

$subjects = mysqli_query($conn, "SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สร้างข้อสอบ / การบ้าน</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(120deg, #eef2f3, #dfe9f3);
    margin: 0;
    padding: 40px;
}

.container {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #34495e;
}

input[type="text"],
input[type="date"],
select,
textarea {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

textarea {
    resize: vertical;
}

.radio-group {
    display: flex;
    gap: 20px;
}

.radio-group label {
    font-weight: normal;
}

input[type="file"] {
    border: none;
}

button {
    background: #4a90e2;
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    background: #357abd;
}

.back {
    display: inline-block;
    margin-left: 15px;
    text-decoration: none;
    color: #555;
    font-size: 14px;
}

.back:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="container">
    <h2>📝 สร้างข้อสอบ / มอบหมายการบ้าน</h2>

    <form method="post" enctype="multipart/form-data">

        <div class="form-group">
            <label>รายวิชา</label>
            <select name="subject_id" required>
                <?php while($s = mysqli_fetch_assoc($subjects)): ?>
                    <option value="<?php echo $s['id']; ?>">
                        <?php echo $s['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>หัวข้อ</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>ประเภท</label>
            <div class="radio-group">
                <label><input type="radio" name="type" value="homework" checked> การบ้าน</label>
                <label><input type="radio" name="type" value="exam"> ข้อสอบ</label>
            </div>
        </div>

        <div class="form-group">
            <label>รายละเอียด</label>
            <textarea name="description" rows="4"></textarea>
        </div>

        <div class="form-group">
            <label>ไฟล์โจทย์ (ถ้ามี)</label>
            <input type="file" name="attachment">
        </div>

        <div class="form-group">
            <label>กำหนดส่ง</label>
            <input type="date" name="due_date" required>
        </div>

        <button type="submit" name="create">📌 ประกาศงาน</button>
        <a href="admin_menu.php" class="back">⬅ กลับหน้าหลัก</a>

    </form>
</div>

</body>
</html>