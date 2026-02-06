<?php
include 'config.php';
session_start();

if ($_SESSION['role'] != 'student') {
    die("หน้านี้สำหรับนักเรียนเท่านั้น");
}

// (ส่วนประมวลผลการส่งงานคงเดิมของคุณ)

$query = "SELECT a.*, s.name as subject_name 
          FROM assignments a 
          JOIN subjects s ON a.subject_id = s.id 
          ORDER BY a.due_date ASC";
$assignments = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ส่งงาน / การบ้าน</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #fdfefe);
            min-height: 100vh;
        }

        .container {
            max-width: 1100px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: middle;
            font-size: 14px;
        }

        th {
            background: #f8fafb;
            color: #555;
        }

        tr:hover {
            background: #f9fcff;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            color: #fff;
            font-size: 12px;
            font-weight: 500;
        }

        .bg-exam {
            background: #e74c3c;
        }

        .bg-work {
            background: #27ae60;
        }

        a {
            color: #5dade2;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        button {
            padding: 8px 14px;
            background: #5dade2;
            border: none;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }

        button:hover {
            background: #3498db;
        }

        hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 35px 0;
        }

        .form-box {
            max-width: 450px;
            background: #f8fafb;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #eee;
        }

        label {
            font-size: 14px;
            color: #555;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 18px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .back {
            margin-top: 30px;
        }

        .back a {
            color: #5dade2;
            font-weight: 500;
        }
    </style>

    <script>
        function selectAssignment(id) {
            document.getElementById('as_id').value = id;
        }
    </script>
</head>

<body>

<div class="container">
    <h2>📚 รายการงานที่ได้รับมอบหมาย</h2>

    <table>
        <tr>
            <th>ประเภท</th>
            <th>วิชา / หัวข้อ</th>
            <th>ไฟล์โจทย์</th>
            <th>กำหนดส่ง</th>
            <th>ส่งงาน</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($assignments)): ?>
        <tr>
            <td>
                <span class="badge <?= ($row['type'] == 'exam') ? 'bg-exam' : 'bg-work'; ?>">
                    <?= ($row['type'] == 'exam') ? 'ข้อสอบ' : 'การบ้าน'; ?>
                </span>
            </td>
            <td>
                <strong><?= htmlspecialchars($row['subject_name']); ?></strong><br>
                <?= htmlspecialchars($row['title']); ?>
            </td>
            <td>
                <?php if($row['attachment_link']): ?>
                    <a href="<?= $row['attachment_link']; ?>" target="_blank">📄 ดาวน์โหลดโจทย์</a>
                <?php else: ?> - <?php endif; ?>
            </td>
            <td><?= $row['due_date']; ?></td>
            <td>
                <button type="button" onclick="selectAssignment('<?= $row['id']; ?>')">
                    เลือกงานนี้
                </button>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <hr>

    <h3>📤 ฟอร์มส่งไฟล์งาน</h3>

    <div class="form-box">
        <form method="post" enctype="multipart/form-data">
            <label>ID งานที่เลือก</label>
            <input type="text" id="as_id" name="assignment_id" readonly required>

            <label>เลือกไฟล์คำตอบ</label>
            <input type="file" name="fileToUpload" required>

            <button type="submit" name="upload">ส่งงาน</button>
        </form>
    </div>

    <div class="back">
        <a href="admin_menu.php">← กลับเมนูหลัก</a>
    </div>
</div>

</body>
</html>