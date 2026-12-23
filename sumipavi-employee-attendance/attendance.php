<?php
$pageTitle = 'Attendance Table';
$activePage = 'attendance';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

$errors = [];
$postedEntry = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empCode = trim($_POST['employee_code'] ?? '');
    $attDate = trim($_POST['attendance_date'] ?? '');
    $status  = trim($_POST['status'] ?? '');
    $checkIn = trim($_POST['check_in'] ?? '');
    $checkOut = trim($_POST['check_out'] ?? '');
    $notes   = trim($_POST['notes'] ?? '');

    if ($empCode === '') $errors[] = 'Select an employee.';
    if ($attDate === '' || !isValidDateString($attDate)) $errors[] = 'Enter a valid attendance date.';
    if (!in_array($status, ['Present', 'Late', 'Leave', 'Absent'], true)) $errors[] = 'Choose a valid status.';

    if (empty($errors)) {
        $postedEntry = compact('empCode', 'attDate', 'status', 'checkIn', 'checkOut', 'notes');
    }
}
?>

<div class="page-head">
  <div>
    <h1>Attendance Table</h1>
    <p>Mark daily attendance via POST or review static sample records</p>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="err-box">
    <?php foreach ($errors as $msg): ?><div><?php echo e($msg); ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($postedEntry !== null): ?>
  <div class="card success-box" style="margin-bottom:18px;">
    <strong>Attendance submitted safely using htmlspecialchars():</strong>
    <p style="margin:6px 0 0;">
      <?php echo e($postedEntry['empCode']); ?> &middot;
      <?php echo e($postedEntry['attDate']); ?> &middot;
      <span class="st-<?php echo e($postedEntry['status']); ?>"><?php echo e($postedEntry['status']); ?></span> &middot;
      <?php echo e($postedEntry['checkIn'] ?: '—'); ?> – <?php echo e($postedEntry['checkOut'] ?: '—'); ?> &middot;
      <?php echo e($postedEntry['notes'] ?: 'No remark'); ?>
    </p>
  </div>
<?php endif; ?>

<div class="card" style="margin-bottom:18px;">
  <h3 style="margin:0 0 12px;">Quick Attendance Entry (POST)</h3>
  <form method="POST" action="attendance.php" class="inline-form">
    <select name="employee_code" required>
      <option value="">Select Employee</option>
      <?php foreach ($employees as $emp): ?>
        <option value="<?php echo e($emp['employee_code']); ?>">
          <?php echo e($emp['employee_code'] . ' — ' . $emp['full_name']); ?>
        </option>
      <?php endforeach; ?>
    </select>
    <input type="date" name="attendance_date" value="<?php echo e(date('Y-m-d')); ?>" required />
    <select name="status" required>
      <option value="Present">Present</option>
      <option value="Late">Late</option>
      <option value="Leave">Leave</option>
      <option value="Absent">Absent</option>
    </select>
    <input type="time" name="check_in" value="09:00" />
    <input type="time" name="check_out" value="18:00" />
    <input type="text" name="notes" placeholder="Remark..." />
    <button type="submit" class="btn btn-primary">Save Entry</button>
  </form>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Employee</th>
        <th>ID</th>
        <th>Department</th>
        <th>Status</th>
        <th>Check In</th>
        <th>Check Out</th>
        <th>Notes</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($attendanceRecords as $row): ?>
        <tr>
          <td><strong><?php echo e($row['employee_name']); ?></strong></td>
          <td class="mono"><?php echo e($row['employee_code']); ?></td>
          <td><?php echo e($row['department']); ?></td>
          <td class="st-<?php echo e($row['status']); ?>"><?php echo e($row['status']); ?></td>
          <td class="mono"><?php echo e($row['check_in'] ?: '—'); ?></td>
          <td class="mono"><?php echo e($row['check_out'] ?: '—'); ?></td>
          <td><?php echo e($row['notes'] ?: '—'); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
