<?php
$navItems = [
    ['id' => 'dashboard', 'label' => 'Dashboard', 'href' => 'index.php', 'section' => 'Workspace'],
    ['id' => 'add-employee', 'label' => 'Add Employee Form', 'href' => 'add-employee.php', 'section' => 'Workspace'],
    ['id' => 'attendance', 'label' => 'Attendance Table', 'href' => 'attendance.php', 'section' => 'Workspace'],
    ['id' => 'employees', 'label' => 'Employees Table', 'href' => 'employees.php', 'section' => 'Tables'],
    ['id' => 'admins', 'label' => 'Admins Table', 'href' => 'admins.php', 'section' => 'Tables'],
    ['id' => 'records', 'label' => 'Attendance Records', 'href' => 'attendance-records.php', 'section' => 'Tables'],
];

$initials = '';
foreach (preg_split('/\s+/', trim($currentUser['full_name'])) as $part) {
    if ($part !== '') {
        $initials .= strtoupper(substr($part, 0, 1));
    }
}
$initials = substr($initials, 0, 2) ?: 'SP';
?>
<aside class="sidebar">
  <div class="sb-brand">SumiPavi</div>
  <nav class="sb-nav" aria-label="Main navigation">
    <div class="sb-label">Workspace</div>
    <?php foreach ($navItems as $item): if ($item['section'] !== 'Workspace') continue; ?>
      <a class="sb-link <?php echo $activePage === $item['id'] ? 'active' : ''; ?>" href="<?php echo e($item['href']); ?>">
        <?php echo e($item['label']); ?>
      </a>
    <?php endforeach; ?>

    <div class="sb-label">Tables</div>
    <?php foreach ($navItems as $item): if ($item['section'] !== 'Tables') continue; ?>
      <a class="sb-link <?php echo $activePage === $item['id'] ? 'active' : ''; ?>" href="<?php echo e($item['href']); ?>">
        <?php echo e($item['label']); ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="sb-foot">
    <div class="sb-user">
      <div class="avatar"><?php echo e($initials); ?></div>
      <div>
        <div class="sb-name"><?php echo e($currentUser['full_name']); ?></div>
        <div class="sb-role"><?php echo e($currentUser['role']); ?></div>
      </div>
    </div>
    <a class="sb-out" href="logout.php">Sign Out</a>
  </div>
</aside>

<div class="main">
  <header class="topbar">
    <div class="crumb">SumiPavi / <strong><?php echo e($pageTitle); ?></strong></div>
    <div class="topbar-meta mono"><?php echo e(date('d M Y')); ?></div>
  </header>
  <main class="content">
