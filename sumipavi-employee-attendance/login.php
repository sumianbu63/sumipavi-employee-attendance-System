<?php
session_start();

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif ($email === 'admin@sumipavi.com' && $password === 'admin123') {
        $_SESSION['sumipavi_admin'] = [
            'full_name' => 'Sumithra',
            'email' => $email,
            'role' => 'Super Admin',
        ];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid credentials. Demo: admin@sumipavi.com / admin123';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Sign In — SumiPavi</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<div class="auth-shell">
  <div class="auth-left">
    <div class="sb-brand" style="border:0;padding:0;">SumiPavi</div>
    <div>
      <h1>Employee Attendance Management</h1>
      <p>PHP includes, POST form validation, and htmlspecialchars() output protection with zero database setup.</p>
    </div>
    <div class="muted-dark">SumiPavi &middot; Internship PHP Edition</div>
  </div>
  <div class="auth-right">
    <div class="auth-card">
      <h2 style="margin:0;">Admin Sign In</h2>
      <p class="muted" style="margin:4px 0 18px;">Sign in to access SumiPavi dashboard</p>
      <?php if ($error !== ''): ?><div class="err-box"><?php echo e($error); ?></div><?php endif; ?>
      <form method="POST" action="login.php">
        <div class="field">
          <label for="email">Admin Email</label>
          <input id="email" name="email" type="email" value="<?php echo e($email); ?>" placeholder="admin@sumipavi.com" required />
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="admin123" required />
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px;">Sign In</button>
      </form>
      <p class="muted" style="margin-top:16px;font-size:12px;">Demo: <span class="mono">admin@sumipavi.com</span> / <span class="mono">admin123</span></p>
    </div>
  </div>
</div>
</body>
</html>
