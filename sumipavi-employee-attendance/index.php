<?php
$pageTitle = 'Dashboard';
$activePage = 'dashboard';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

$totalEmployees = count($employees);
$presentCount = 0;
$lateCount = 0;
$leaveCount = 0;
$absentCount = 0;

foreach ($attendanceRecords as $row) {
    if ($row['status'] === 'Present') $presentCount++;
    elseif ($row['status'] === 'Late') $lateCount++;
    elseif ($row['status'] === 'Leave') $leaveCount++;
    elseif ($row['status'] === 'Absent') $absentCount++;
}

$rate = $totalEmployees > 0 ? round((($presentCount + $lateCount) / $totalEmployees) * 100) : 0;
?>

<div class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p>Daily attendance overview using PHP includes (no database connected)</p>
  </div>
  <a class="btn btn-primary" href="add-employee.php">+ Add Employee</a>
</div>

<div class="kpi-grid">
  <div class="card">
    <div class="kpi-label">Total Employees</div>
    <div class="kpi-value mono"><?php echo e($totalEmployees); ?></div>
    <div class="kpi-sub">Loaded from sample-data.php</div>
  </div>
  <div class="card">
    <div class="kpi-label">Present Today</div>
    <div class="kpi-value mono st-Present"><?php echo e($presentCount); ?></div>
    <div class="kpi-sub"><?php echo e($lateCount); ?> marked late</div>
  </div>
  <div class="card">
    <div class="kpi-label">Absent / Leave</div>
    <div class="kpi-value mono st-Absent"><?php echo e($absentCount + $leaveCount); ?></div>
    <div class="kpi-sub"><?php echo e($absentCount); ?> absent &middot; <?php echo e($leaveCount); ?> on leave</div>
  </div>
  <div class="card">
    <div class="kpi-label">Attendance Rate</div>
    <div class="kpi-value mono"><?php echo e($rate); ?>%</div>
    <div class="kpi-sub"><?php echo e(count($attendanceRecords)); ?> records today</div>
  </div>
</div>

<div class="two-col">
  <div class="card">
    <h3 style="margin:0 0 6px;">Department Attendance</h3>
    <p class="muted" style="margin:0 0 16px;">Calculated from static PHP arrays</p>
    <?php foreach ($departments as $dept):
      $deptTotal = 0;
      $deptOk = 0;
      foreach ($attendanceRecords as $rec) {
          if ($rec['department'] === $dept) {
              $deptTotal++;
              if ($rec['status'] === 'Present' || $rec['status'] === 'Late') {
                  $deptOk++;
              }
          }
      }
      $pct = $deptTotal > 0 ? round(($deptOk / $deptTotal) * 100) : 0;
    ?>
      <div class="bar-row">
        <div class="bar-meta">
          <span><?php echo e($dept); ?></span>
          <span class="mono"><?php echo e($deptOk); ?>/<?php echo e($deptTotal); ?> (<?php echo e($pct); ?>%)</span>
        </div>
        <div class="bar-track"><div class="bar-fill" style="width: <?php echo e($pct); ?>%"></div></div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="card">
    <h3 style="margin:0 0 6px;">Today's Internship Tasks</h3>
    <p class="muted" style="margin:0 0 14px;">Completed inside this PHP folder</p>
    <ul class="task-list">
      <li>1. Renamed pages to <code>.php</code> inside <code>C:\laragon\www\sumipavi-employee-attendance\</code></li>
      <li>2. Created <code>header.php</code>, <code>navbar.php</code>, <code>footer.php</code> and included them on every page</li>
      <li>3. Submitted forms using HTTP <code>POST</code></li>
      <li>4. Validated empty values, email, phone number, and date in PHP</li>
      <li>5. Escaped all displayed data with <code>htmlspecialchars()</code></li>
    </ul>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
