<?php
$pageTitle = 'Attendance Records';
$activePage = 'records';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="page-head">
  <div>
    <h1>Attendance Records Table</h1>
    <p><?php echo e(count($attendanceRecords)); ?> static records (database.sql included for future week)</p>
  </div>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>attendance_date</th>
        <th>employee_code</th>
        <th>employee_name</th>
        <th>status</th>
        <th>check_in</th>
        <th>check_out</th>
        <th>notes</th>
        <th>marked_by</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($attendanceRecords as $row): ?>
        <tr>
          <td class="mono"><?php echo e($row['date']); ?></td>
          <td class="mono"><?php echo e($row['employee_code']); ?></td>
          <td><strong><?php echo e($row['employee_name']); ?></strong></td>
          <td class="st-<?php echo e($row['status']); ?>"><?php echo e($row['status']); ?></td>
          <td class="mono"><?php echo e($row['check_in'] ?: '—'); ?></td>
          <td class="mono"><?php echo e($row['check_out'] ?: '—'); ?></td>
          <td><?php echo e($row['notes'] ?: '—'); ?></td>
          <td><?php echo e($row['marked_by']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
