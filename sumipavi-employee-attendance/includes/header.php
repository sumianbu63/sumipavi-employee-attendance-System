<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Helper to escape all output safely against XSS.
 */
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate YYYY-MM-DD date using PHP checkdate().
 */
function isValidDateString(string $date): bool {
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parts)) {
        return false;
    }
    return checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]);
}

/**
 * Validate Indian mobile number: 10 digits starting with 6, 7, 8, or 9 (optional +91 prefix).
 */
function isValidPhone(string $phone): bool {
    if (!preg_match('/^[0-9+\-\s()]+$/', $phone)) {
        return false;
    }
    $compact = preg_replace('/[\s\-()]/', '', $phone);
    return preg_match('/^(?:\+91|91)?[6-9]\d{9}$/', $compact) === 1;
}

/**
 * Normalize Employee ID for case-insensitive, hyphen-insensitive uniqueness checks.
 */
function normalizeEmployeeCode(string $code): string {
    return strtoupper(preg_replace('/[\s\-]+/', '', trim($code)));
}

/**
 * Check if an Employee ID already exists in static array or session additions.
 */
function isDuplicateEmployeeCode(string $code, array $existingEmployees): bool {
    $target = normalizeEmployeeCode($code);
    if ($target === '') {
        return false;
    }
    foreach ($existingEmployees as $emp) {
        if (normalizeEmployeeCode($emp['employee_code'] ?? '') === $target) {
            return true;
        }
    }
    return false;
}

/**
 * Compute next unused Employee ID (e.g. SP-111, SP-112).
 */
function getNextEmployeeCode(array $existingEmployees): string {
    $max = 100;
    foreach ($existingEmployees as $emp) {
        if (preg_match('/(\d+)$/', (string)($emp['employee_code'] ?? ''), $m)) {
            $num = (int)$m[1];
            if ($num > $max) {
                $max = $num;
            }
        }
    }
    return 'SP-' . ($max + 1);
}

$pageTitle = $pageTitle ?? 'Dashboard';
$activePage = $activePage ?? 'dashboard';
$currentUser = $_SESSION['sumipavi_admin'] ?? [
    'full_name' => 'Sumithra',
    'email' => 'admin@sumipavi.com',
    'role' => 'Super Admin'
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo e($pageTitle); ?> — SumiPavi</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<div class="app-shell">
