<?php
include 'config.php';
session_start();

// ตรวจสอบสิทธิ์
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    die("หน้านี้สำหรับครูเท่านั้น <a href='admin_menu.php'>กลับหน้าหลัก</a>");
}

$sql = "SELECT 
            s.id AS submission_id,
            u.name AS student_name,
            a.title AS task_title,
            a.type AS task_type,
            a.attachment_link AS question_file,
            s.file_link AS student_file,
            s.submitted_at
        FROM submissions s
        JOIN students st ON s.student_id = st.id
        JOIN users u ON st.user_id = u.id
        JOIN assignments a ON s.assignment_id = a.id
        ORDER BY s.submitted_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ระบบตรวจงาน</title>

<style>
body {
    font-family: 'Segoe UI', 'Sarabun', sans-serif;
    background: linear-gradient(120deg, #eef2f3, #e3edf7);
    margin: 0;
    padding: 30px;
}

.container {
    max-width: 1100px;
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

.header p {
    margin: 0;
    font-size: 14px;
    color: #555;
}

.header a {
    color: #4a90e2;
    text-decoration: none;
}

.header a:hover {
    text-decoration: underline;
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
    font-weight: 600;
}

tr:nth-child(even) {
    background: #f8fafc;
}

tr:hover {
    background: #eef5ff;
}

.badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    color: white;
}

.bg-exam {
    background: #e74c3c;
}

.bg-homework {
    background: #27ae60;
}

.btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    color: white;
}

.btn-question {
    background: #6c757d;
}

.btn-view {
    background: #17a2b8;
}

.btn:hover {
    opacity: 0.85;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>📋 ตรวจงาน / ตรวจข้อสอบ</h2>
        <p>
            ครูผู้ตรวจ: <strong><?php echo $_SESSION['name']; ?></strong> |
            <a href="admin_menu.php">กลับหน้าหลัก</a>
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>วัน-เวลาที่ส่ง</th>
                <th>ชื่อนักเรียน</th>
                <th>หัวข้อ</th>
                <th>ประเภท</th>
                <th>ไฟล์โจทย์</th>
                <th>ไฟล์งาน</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo date('d/m/Y H:i', strtotime($row['submitted_at'])); ?></td>
                <td><?php echo $row['student_name']; ?></td>
                <td><?php echo $row['task_title']; ?></td>
                <td>
                    <span class="badge <?php echo ($row['task_type']=='exam')?'bg-exam':'bg-homework'; ?>">
                        <?php echo ($row['task_type']=='exam')?'ข้อสอบ':'การบ้าน'; ?>
                    </span>
                </td>
                <td>
                    <?php if($row['question_file']): ?>
                        <a href="<?php echo $row['question_file']; ?>" target="_blank" class="btn btn-question">📄 โจทย์</a>
                    <?php else: ?> - <?php endif; ?>
                </td>
                <td>
                    <a href="<?php echo $row['student_file']; ?>" target="_blank" class="btn btn-view">🔍 เปิดตรวจ</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center; padding:20px;">
                    ยังไม่มีข้อมูลการส่งงาน
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>