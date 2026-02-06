<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

// ถ้าเป็นครูและมีการกดปุ่มสร้าง
if ($role == 'teacher' && isset($_POST['add_subject'])) {
    $name = $_POST['subject_name'];
    mysqli_query($conn, "INSERT INTO subjects (name) VALUES ('$name')");
    $success = "สร้างหลักสูตรสำเร็จ!";
}

// ดึงข้อมูลวิชามาโชว์ (ดูได้ทุกคน)
$result = mysqli_query($conn, "SELECT * FROM subjects");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายวิชา / หลักสูตร</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #fdfefe);
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            padding: 40px;
        }

        h2, h3 {
            margin-top: 0;
            color: #2c3e50;
            font-weight: 500;
        }

        .subject-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .subject-list li {
            padding: 14px 18px;
            background: #f8fafb;
            border-radius: 10px;
            margin-bottom: 12px;
            border: 1px solid #eee;
            font-size: 15px;
        }

        .success {
            background: #e8f8f5;
            color: #27ae60;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 35px 0;
        }

        label {
            font-size: 14px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        input:focus {
            border-color: #5dade2;
            outline: none;
            box-shadow: 0 0 0 2px rgba(93,173,226,0.2);
        }

        button {
            padding: 12px 24px;
            background: #5dade2;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #3498db;
        }

        .back {
            margin-top: 30px;
            text-align: center;
        }

        .back a {
            color: #5dade2;
            text-decoration: none;
            font-weight: 500;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>📘 รายวิชา / หลักสูตร</h2>

    <?php if (!empty($success)) : ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <ul class="subject-list">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <li><?= htmlspecialchars($row['name']); ?></li>
        <?php endwhile; ?>
    </ul>

    <?php if ($role == 'teacher'): ?>
        <hr>
        <h3>➕ สร้างหลักสูตรใหม่ (เฉพาะครู)</h3>
        <form method="post">
            <label>ชื่อวิชา</label>
            <input type="text" name="subject_name" required>
            <button type="submit" name="add_subject">บันทึก</button>
        </form>
    <?php endif; ?>

    <div class="back">
        <a href="admin_menu.php">← กลับเมนูหลัก</a>
    </div>
</div>

</body>
</html>