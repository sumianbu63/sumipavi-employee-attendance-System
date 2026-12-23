<?php
// Static PHP arrays (No database required for today's task)

$admins = [
    ['id' => 'adm_sumi', 'full_name' => 'Sumithra', 'email' => 'admin@sumipavi.com', 'role' => 'Super Admin', 'status' => 'Active', 'created_at' => '24 Aug 2026', 'last_login_at' => '22 Dec 2026'],
    ['id' => 'adm_pavi', 'full_name' => 'Pavithra R.', 'email' => 'pavi@sumipavi.com', 'role' => 'HR Admin', 'status' => 'Active', 'created_at' => '18 Sept 2026', 'last_login_at' => '21 Dec 2026'],
    ['id' => 'adm_karthik', 'full_name' => 'Karthik Selvan', 'email' => 'karthik.ops@sumipavi.com', 'role' => 'Supervisor', 'status' => 'Active', 'created_at' => '25 Oct 2026', 'last_login_at' => '20 Dec 2026'],
];

$employees = [
    ['id' => 'emp_1', 'employee_code' => 'SP-101', 'full_name' => 'Aravind Kumar', 'email' => 'aravind@sumipavi.com', 'phone' => '+91 98401 22314', 'department' => 'Engineering', 'designation' => 'Frontend Developer', 'shift' => '09:00 – 18:00', 'joining_date' => '2024-03-11', 'status' => 'Active'],
    ['id' => 'emp_2', 'employee_code' => 'SP-102', 'full_name' => 'Divya Bharathi', 'email' => 'divya@sumipavi.com', 'phone' => '+91 98402 33918', 'department' => 'Design', 'designation' => 'UI/UX Designer', 'shift' => '09:30 – 18:30', 'joining_date' => '2024-05-20', 'status' => 'Active'],
    ['id' => 'emp_3', 'employee_code' => 'SP-103', 'full_name' => 'Vigneshwaran M', 'email' => 'vignesh@sumipavi.com', 'phone' => '+91 98403 88218', 'department' => 'Engineering', 'designation' => 'Backend Engineer', 'shift' => '09:00 – 18:00', 'joining_date' => '2023-11-04', 'status' => 'Active'],
    ['id' => 'emp_4', 'employee_code' => 'SP-104', 'full_name' => 'Keerthana S', 'email' => 'keerthana@sumipavi.com', 'phone' => '+91 97901 66412', 'department' => 'Human Resources', 'designation' => 'HR Executive', 'shift' => '09:30 – 18:30', 'joining_date' => '2024-08-01', 'status' => 'Active'],
    ['id' => 'emp_5', 'employee_code' => 'SP-105', 'full_name' => 'Surya Prakash', 'email' => 'surya@sumipavi.com', 'phone' => '+91 98405 44399', 'department' => 'Operations', 'designation' => 'Operations Lead', 'shift' => '09:00 – 18:00', 'joining_date' => '2023-09-18', 'status' => 'Active'],
    ['id' => 'emp_6', 'employee_code' => 'SP-106', 'full_name' => 'Nivetha Raj', 'email' => 'nivetha@sumipavi.com', 'phone' => '+91 98845 77102', 'department' => 'Finance', 'designation' => 'Accounts Analyst', 'shift' => '09:30 – 18:30', 'joining_date' => '2024-02-05', 'status' => 'Active'],
    ['id' => 'emp_7', 'employee_code' => 'SP-107', 'full_name' => 'Pradeep Natarajan', 'email' => 'pradeep@sumipavi.com', 'phone' => '+91 95661 31298', 'department' => 'Sales', 'designation' => 'Account Executive', 'shift' => '13:00 – 22:00', 'joining_date' => '2024-09-02', 'status' => 'Active'],
    ['id' => 'emp_8', 'employee_code' => 'SP-108', 'full_name' => 'Ananya Sundar', 'email' => 'ananya@sumipavi.com', 'phone' => '+91 98408 88101', 'department' => 'Engineering', 'designation' => 'QA Engineer', 'shift' => '09:00 – 18:00', 'joining_date' => '2025-01-13', 'status' => 'Active'],
    ['id' => 'emp_9', 'employee_code' => 'SP-109', 'full_name' => 'Harish Balaji', 'email' => 'harish@sumipavi.com', 'phone' => '+91 98941 14788', 'department' => 'Operations', 'designation' => 'Shift Coordinator', 'shift' => '13:00 – 22:00', 'joining_date' => '2024-10-08', 'status' => 'Active'],
    ['id' => 'emp_10', 'employee_code' => 'SP-110', 'full_name' => 'Meenakshi Iyer', 'email' => 'meenakshi@sumipavi.com', 'phone' => '+91 98412 98876', 'department' => 'Design', 'designation' => 'Content Designer', 'shift' => '09:30 – 18:30', 'joining_date' => '2025-03-04', 'status' => 'Active'],
];

$attendanceRecords = [
    ['date' => '2026-12-22', 'employee_code' => 'SP-101', 'employee_name' => 'Aravind Kumar', 'department' => 'Engineering', 'status' => 'Present', 'check_in' => '08:57', 'check_out' => '18:10', 'notes' => '', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-102', 'employee_name' => 'Divya Bharathi', 'department' => 'Design', 'status' => 'Present', 'check_in' => '09:22', 'check_out' => '18:31', 'notes' => '', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-103', 'employee_name' => 'Vigneshwaran M', 'department' => 'Engineering', 'status' => 'Late', 'check_in' => '09:52', 'check_out' => '18:45', 'notes' => 'Traffic delay reported', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-104', 'employee_name' => 'Keerthana S', 'department' => 'Human Resources', 'status' => 'Present', 'check_in' => '09:22', 'check_out' => '18:31', 'notes' => '', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-105', 'employee_name' => 'Surya Prakash', 'department' => 'Operations', 'status' => 'Present', 'check_in' => '08:57', 'check_out' => '18:10', 'notes' => '', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-106', 'employee_name' => 'Nivetha Raj', 'department' => 'Finance', 'status' => 'Present', 'check_in' => '09:22', 'check_out' => '18:31', 'notes' => '', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-107', 'employee_name' => 'Pradeep Natarajan', 'department' => 'Sales', 'status' => 'Leave', 'check_in' => '', 'check_out' => '', 'notes' => 'Approved casual leave', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-108', 'employee_name' => 'Ananya Sundar', 'department' => 'Engineering', 'status' => 'Present', 'check_in' => '08:57', 'check_out' => '18:10', 'notes' => '', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-109', 'employee_name' => 'Harish Balaji', 'department' => 'Operations', 'status' => 'Absent', 'check_in' => '', 'check_out' => '', 'notes' => 'Uninformed absence', 'marked_by' => 'Sumithra'],
    ['date' => '2026-12-22', 'employee_code' => 'SP-110', 'employee_name' => 'Meenakshi Iyer', 'department' => 'Design', 'status' => 'Present', 'check_in' => '09:22', 'check_out' => '18:31', 'notes' => '', 'marked_by' => 'Sumithra'],
];

$departments = ['Engineering', 'Design', 'Operations', 'Human Resources', 'Finance', 'Sales'];
$shifts = ['09:00 – 18:00', '09:30 – 18:30', '13:00 – 22:00'];
?>
