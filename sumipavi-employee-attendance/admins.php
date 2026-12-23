<?php
$pageTitle = 'Admins Table';
$activePage = 'admins';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

$allAdmins = $admins;
if (!empty($_SESSION['submitted_admins'])) {
    foreach ($_SESSION['submitted_admins'] as $adm) {
        $allAdmins[] = $adm;
    }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? 'HR Admin');

    if ($name === '') $errors[] = 'Admin name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid admin email.';

    if (empty($errors)) {
        $newAdmin = [
            'id' => 'adm_' . time(),
            'full_name' => $name,
            'email' => $email,
            'role' => $role,
            'status' => 'Active',
            'created_at' => date('d M Y'),
            'last_login_at' => date('d M Y'),
        ];
        $_SESSION['submitted_admins'][] = $newAdmin;
        $allAdmins[] = $newAdmin;
    }
}
?>

<div class="page-head">
  <div>
    <h1>Admins Table</h1>
    <p><?php echo e(count($allAdmins)); ?> administrator records (no database)</p>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="err-box">
    <?php foreach ($errors as $msg): ?><div><?php echo e($msg); ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="card" style="margin-bottom:18px;">
  <h3 style="margin:0 0 12px;">Add Admin (POST)</h3>
  <form method="POST" action="admins.php" class="inline-form">
    <input type="text" name="full_name" placeholder="Full Name" required />
    <input type="email" name="email" placeholder="email@sumipavi.com" required />
    <select name="role">
      <option value="Super Admin">Super Admin</option>
      <option value="HR Admin" selected>HR Admin</option>
      <option value="Supervisor">Supervisor</option>
    </select>
    <button type="submit" class="btn btn-primary">Add Admin</button>
  </form>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>full_name</th>
        <th>email</th>
        <th>role</th>
        <th>status</th>
        <th>created_at</th>
        <th>last_login_at</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($allAdmins as $adm): ?>
        <tr>
          <td><strong><?php echo e($adm['full_name']); ?></strong></td>
          <td><?php echo e($adm['email']); ?></td>
          <td><?php echo e($adm['role']); ?></td>
          <td class="st-Present"><?php echo e($adm['status']); ?></td>
          <td class="mono"><?php echo e($adm['created_at']); ?></td>
          <td class="mono"><?php echo e($adm['last_login_at']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
