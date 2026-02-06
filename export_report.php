<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ================= EXPORT CSV =================
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=report_grades.csv');
    $output = fopen('php://output', 'w');

    // ป้องกันภาษาไทยเพี้ยนใน Excel
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($output, ['ชื่อนักเรียน', 'รายวิชา', 'คะแนน']);

    $sql = "SELECT u.name AS s_name, sub.name AS sub_name, g.score
            FROM grades g
            JOIN students s ON g.student_id = s.id
            JOIN users u ON s.user_id = u.id
            JOIN subjects sub ON g.subject_id = sub.id";

    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายงานสรุปผลการเรียน</title>

<style>
body {
    font-family: 'Segoe UI', 'Sarabun', sans-serif;
    background: linear-gradient(120deg, #eef2f3, #e3edf7);
    padding: 30px;
}

.container {
    max-width: 1000px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.header h2 {
    margin: 0;
    color: #2c3e50;
}

.actions a {
    text-decoration: none;
    margin-left: 10px;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 14px;
    color: white;
}

.btn-export {
    background: #28a745;
}

.btn-back {
    background: #6c757d;
}

.actions a:hover {
    opacity: 0.85;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 14px;
    text-align: left;
}

th {
    background: #4a90e2;
    color: white;
}

tr:nth-child(even) {
    background: #f8fafc;
}

tr:hover {
    background: #eef5ff;
}

.score {
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>📊 รายงานสรุปผลการเรียน</h2>
        <div class="actions">
            <a href="?export=csv" class="btn-export">📥 ดาวน์โหลด Excel</a>
            <a href="admin_menu.php" class="btn-back">↩ กลับหน้าหลัก</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ชื่อนักเรียน</th>
                <th>รายวิชา</th>
                <th>คะแนน</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT u.name AS s_name, sub.name AS sub_name, g.score
                FROM grades g
                JOIN students s ON g.student_id = s.id
                JOIN users u ON s.user_id = u.id
                JOIN subjects sub ON g.subject_id = sub.id";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
        ?>
            <tr>
                <td><?php echo $row['s_name']; ?></td>
                <td><?php echo $row['sub_name']; ?></td>
                <td class="score"><?php echo $row['score']; ?></td>
            </tr>
        <?php endwhile; else: ?>
            <tr>
                <td colspan="3" style="text-align:center;">ยังไม่มีข้อมูลคะแนน</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>