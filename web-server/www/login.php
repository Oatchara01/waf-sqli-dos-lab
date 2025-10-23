<?php
require_once 'dbconfig.php';

// ถ้ามี POST ให้ตรวจ (vulnerable: concatenated SQL)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = isset($_POST['username']) ? $_POST['username'] : '';
    $p = isset($_POST['password']) ? $_POST['password'] : '';

    // เปราะ: ไม่ใช้ prepared statements -> SQL Injection ทดลองได้
    $sql = "SELECT id, username FROM users WHERE username = '$u' AND password = '$p' LIMIT 1";
    try {
        $row = $pdo->query($sql)->fetch();
        if ($row) {
            echo "Login success: " . htmlspecialchars($row['username']);
        } else {
            echo "Login failed";
        }
    } catch (Exception $e) {
        echo "Query error: " . $e->getMessage();
    }
    exit;
}

// แบบฟอร์ม login (GET)
?>
<!doctype html>
<html>
  <body>
    <h2>Login (vulnerable test)</h2>
    <form method="post">
      Username: <input name="username"><br>
      Password: <input name="password"><br>
      <button type="submit">Login</button>
    </form>
  </body>
</html>
