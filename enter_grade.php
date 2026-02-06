<?php
include 'config.php';
session_start();

// ตรวจสอบ Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// --- ส่วนของครู: จัดการการบันทึกคะแนน ---
if ($role == 'teacher') {
    if (isset($_POST['submit_grade'])) {
        $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
        $sub_id = mysqli_real_escape_string($conn, $_POST['subject_id']);
        $score = mysqli_real_escape_string($conn, $_POST['score']);

        $check_sql = "SELECT id FROM grades WHERE student_id = '$student_id' AND subject_id = '$sub_id'";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            $sql = "UPDATE grades SET score = '$score' WHERE student_id = '$student_id' AND subject_id = '$sub_id'";
        } else {
            $sql = "INSERT INTO grades (student_id, subject_id, score) VALUES ('$student_id', '$sub_id', '$score')";
        }

        if (mysqli_query($conn, $sql)) {
            $success = "บันทึกคะแนนเรียบร้อยแล้ว";
        }
    }

    $students_list = mysqli_query($conn, "SELECT s.id, u.name FROM students s JOIN users u ON s.user_id = u.id");
    $subjects_list = mysqli_query($conn, "SELECT * FROM subjects");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบจัดการเกรดและคะแนน</title>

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
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        h2 {
            margin-top: 0;
            color: #2c3e50;
            font-weight: 500;
        }

        .success {
            background: #e8f8f5;
            color: #27ae60;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-size: 14px;
            color: #555;
            display: block;
            margin-bottom: 6px;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        select:focus, input:focus {
            border-color: #5dade2;
            outline: none;
            box-shadow: 0 0 0 2px rgba(93,173,226,0.2);
        }

        button {
            background: #5dade2;
            color: #fff;
            border: none;
            padding: 12px 26px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        button:hover {
            background: #3498db;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f8fafb;
            color: #555;
        }

        tr:hover {
            background: #f9fcff;
        }

        .pass {
            color: #27ae60;
            font-weight: 500;
        }

        .fail {
            color: #e74c3c;
            font-weight: 500;
        }

        .back {
            margin-top: 30px;
        }

        .back a {
            color: #5dade2;
            font-weight: 500;
            text-decoration: none;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">

<?php if ($role == 'teacher'): ?>

    <h2>👨‍🏫 สำหรับอาจารย์: กรอกคะแนนนักเรียน</h2>

    <?php if (!empty($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>เลือกนักเรียน</label>
            <select name="student_id" required>
                <option value="">-- รายชื่อนักเรียน --</option>
                <?php while($row = mysqli_fetch_assoc($students_list)): ?>
                    <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>เลือกรายวิชา</label>
            <select name="subject_id" required>
                <option value="">-- รายชื่อวิชา --</option>
                <?php while($row = mysqli_fetch_assoc($subjects_list)): ?>
                    <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>คะแนน (0–100)</label>
            <input type="number" name="score" min="0" max="100" step="0.01" required>
        </div>

        <button type="submit" name="submit_grade">บันทึกคะแนน</button>
    </form>

<?php else: ?>

    <h2>🎓 ผลการเรียนของคุณ: <?= htmlspecialchars($_SESSION['name']); ?></h2>

    <table>
        <thead>
            <tr>
                <th>รายวิชา</th>
                <th>คะแนน</th>
                <th>การประเมิน</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT s.name as subject_name, g.score 
                    FROM grades g 
                    JOIN subjects s ON g.subject_id = s.id 
                    WHERE g.student_id = (SELECT id FROM students WHERE user_id = '$user_id')";
            $res = mysqli_query($conn, $sql);

            if (mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $score = $row['score'];
                    $grade = ($score >= 50)
                        ? "<span class='pass'>ผ่าน</span>"
                        : "<span class='fail'>ไม่ผ่าน</span>";

                    echo "<tr>
                            <td>{$row['subject_name']}</td>
                            <td>{$score}</td>
                            <td>{$grade}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>ยังไม่มีข้อมูลคะแนน</td></tr>";
            }
            ?>
        </tbody>
    </table>

<?php endif; ?>

    <div class="back">
        <a href="admin_menu.php">← กลับเมนูหลัก</a>
    </div>

</div>

</body>
</html>