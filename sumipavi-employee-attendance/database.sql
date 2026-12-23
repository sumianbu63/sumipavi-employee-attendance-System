-- SumiPavi - Employee Attendance System (MySQL / InfinityFree Ready)

CREATE TABLE admins (
  id VARCHAR(40) PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('Super Admin', 'HR Admin', 'Supervisor') DEFAULT 'HR Admin',
  status ENUM('Active', 'Inactive') DEFAULT 'Active',
  created_at DATE NOT NULL,
  last_login_at VARCHAR(40) DEFAULT NULL
);

CREATE TABLE employees (
  id VARCHAR(40) PRIMARY KEY,
  employee_code VARCHAR(20) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT '',
  department VARCHAR(80) NOT NULL,
  designation VARCHAR(120) NOT NULL,
  shift VARCHAR(40) NOT NULL,
  joining_date DATE NOT NULL,
  status ENUM('Active', 'Inactive') DEFAULT 'Active'
);

CREATE TABLE attendance (
  id VARCHAR(60) PRIMARY KEY,
  employee_id VARCHAR(40) NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('Present', 'Late', 'Leave', 'Absent') NOT NULL,
  check_in VARCHAR(10) DEFAULT '',
  check_out VARCHAR(10) DEFAULT '',
  notes VARCHAR(255) DEFAULT '',
  marked_by VARCHAR(100) DEFAULT '',
  UNIQUE KEY uq_emp_date (employee_id, attendance_date),
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);