<?php
include 'config.php';

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // ในงานจริงควรใช้ password_hash
    $role = $_POST['role'];

    // ตรวจสอบ Email ซ้ำ
    $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email นี้มีในระบบแล้ว";
    } else {
        $sql_user = "INSERT INTO users (name, email, password, role)
                     VALUES ('$name', '$email', '$password', '$role')";

        if (mysqli_query($conn, $sql_user)) {
            $user_id = mysqli_insert_id($conn);

            if ($role == 'student') {
                mysqli_query($conn, "INSERT INTO students (user_id, class_level)
                                     VALUES ('$user_id', 'Unassigned')");
            } elseif ($role == 'teacher') {
                mysqli_query($conn, "INSERT INTO teachers (user_id, department)
                                     VALUES ('$user_id', 'General')");
            }

            echo "<script>alert('ลงทะเบียนสำเร็จ'); window.location='login.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก - Education Platform</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #fdfefe);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-box {
            background: #ffffff;
            width: 420px;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
            font-weight: 500;
        }

        label {
            font-size: 14px;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        input:focus, select:focus {
            border-color: #5dade2;
            outline: none;
            box-shadow: 0 0 0 2px rgba(93, 173, 226, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #5dade2;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #3498db;
        }

        .error {
            background: #fdecea;
            color: #e74c3c;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 14px;
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .login-link a {
            color: #5dade2;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="register-box">
    <h2>สมัครสมาชิก</h2>

    <?php if (!empty($error)) : ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <label>ชื่อ-นามสกุล</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>บทบาท</label>
        <select name="role">
            <option value="student">นักเรียน</option>
            <option value="teacher">ครู</option>
            <option value="admin">ผู้ดูแลระบบ (Admin)</option>
        </select>

        <button type="submit" name="register">สมัครสมาชิก</button>
    </form>

    <div class="login-link">
        มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
    </div>
</div>

</body>
</html>