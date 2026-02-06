<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$name = $_SESSION['name'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Main Menu</title>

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

        h1 {
            margin-top: 0;
            color: #2c3e50;
            font-weight: 500;
        }

        .role {
            color: #5dade2;
            font-size: 14px;
        }

        hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 25px 0;
        }

        ul {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        ul li a {
            display: block;
            padding: 18px;
            background: #f8fafb;
            border-radius: 12px;
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: 0.3s;
            border: 1px solid #eee;
        }

        ul li a:hover {
            background: #5dade2;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(93,173,226,0.3);
        }

        .logout {
            margin-top: 30px;
            text-align: center;
        }

        .logout a {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 500;
        }

        .logout a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>
        ยินดีต้อนรับ, <?= htmlspecialchars($name); ?>
        <div class="role">(<?= htmlspecialchars($role); ?>)</div>
    </h1>

    <hr>

    <ul>
        <li><a href="admin_subjects.php">📘 รายวิชา / หลักสูตร</a></li>

        <?php if ($role == 'teacher'): ?>
            <li><a href="enter_grade.php">📝 บันทึกเกรดและประเมินผล</a></li>
            <li><a href="create_assignment.php">📄 ออกข้อสอบ / สั่งการบ้าน</a></li>
            <li><a href="check_submissions.php">✅ ตรวจงาน / เช็คการส่งงาน</a></li>
        <?php else: ?>
            <li><a href="enter_grade.php">📊 ดูผลการเรียน</a></li>
            <li><a href="submit_work.php">📤 ดูข้อสอบและส่งการบ้าน</a></li>
        <?php endif; ?>

        <li><a href="export_report.php">📁 Report / Export ข้อมูล</a></li>
    </ul>

    <div class="logout">
        <a href="logout.php">ออกจากระบบ</a>
    </div>
</div>

</body>
</html>