<?php
// admin_login.php
if (session_status() === PHP_SESSION_NONE) session_start();

// Database settings
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'athlet_login';

// Connect
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) die("DB Connect Error: " . $conn->connect_error);
$conn->set_charset('utf8mb4');

// --- Ensure admin table exists ---
$create = "
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
$conn->query($create);

// --- Ensure multiple admin users exist ---
$admins = [
    ['username' => 'saji', 'password' => 'saji88'],
    ['username' => 'revanth', 'password' => 'reva']
];

foreach ($admins as $adm) {
    $username = $adm['username'];
    $password_plain = $adm['password'];

    $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $hash = password_hash($password_plain, PASSWORD_DEFAULT);
        $ins = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $ins->bind_param("ss", $username, $hash);
        $ins->execute();
        $ins->close();
    }
    $stmt->close();
}

// --- Handle login ---
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = trim($_POST['username'] ?? '');
    $pass_input = $_POST['password'] ?? '';

    if ($user_input && $pass_input) {
        $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $user_input);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($pass_input, $user['password'])) {
            $_SESSION['admin'] = $user['username'];
            $_SESSION['admin_id'] = $user['id'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Please enter username and password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <style>
      body { font-family: Arial; background: #f7f7f7; }
      .box { background: #fff; padding: 20px; border-radius: 8px; width: 320px; margin: 80px auto; box-shadow: 0 2px 10px rgba(0,0,0,0.05);}
      input { width: 100%; padding: 8px; margin: 6px 0; box-sizing: border-box; }
      .err { color: #b00020; margin-bottom: 10px; }
      button { width: 100%; padding: 10px; border: 0; border-radius: 4px; background: #007bff; color: #fff; cursor:pointer; }
      button:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="box">
    <h2 style="margin-top:0">Admin Login</h2>
    <?php if ($error) echo '<div class="err">'.htmlspecialchars($error).'</div>'; ?>
    <form method="post" action="">
        <label>Username</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
