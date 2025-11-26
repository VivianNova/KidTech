<?php
// One-time setup script to create required tables. Run once from the browser or CLI.
// WARNING: Run only once. It uses IF NOT EXISTS so it's safe to re-run.

require_once __DIR__ . '/db_connect.php';

$queries = [];

$queries[] = "CREATE TABLE IF NOT EXISTS students (
  id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  firstname VARCHAR(100) NOT NULL,
  lastname VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE,
  password VARCHAR(255) NOT NULL,
  reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$queries[] = "CREATE TABLE IF NOT EXISTS courses (
  id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$queries[] = "CREATE TABLE IF NOT EXISTS materials (
  id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  file_path VARCHAR(255) NOT NULL,
  upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$queries[] = "CREATE TABLE IF NOT EXISTS enrollments (
  id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id INT(10) UNSIGNED NOT NULL,
  student_email VARCHAR(150) NOT NULL,
  enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
)";

$queries[] = "CREATE TABLE IF NOT EXISTS messages (
  id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT(10) UNSIGNED,
  message TEXT NOT NULL,
  sent_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE SET NULL
)";

foreach ($queries as $q) {
    if ($conn->query($q) === TRUE) {
        echo "Query executed successfully.<br>";
    } else {
        echo "Error executing query: " . $conn->error . "<br>";
    }
}

// Insert sample data if tables are empty
$check = $conn->query('SELECT COUNT(*) as c FROM courses');
$row = $check->fetch_assoc();
if (intval($row['c']) === 0) {
  $conn->query("INSERT INTO courses (title, description) VALUES
    ('Intro to Coding for Kids','A playful intro course teaching block and text coding.'),
    ('Robotics Workshops','Hands-on workshops building simple robots and circuits.'),
    ('Game Development Basics','Design and build simple games using kid-friendly tools.')");
  echo "Inserted sample courses.<br>";
}

$check2 = $conn->query('SELECT COUNT(*) as c FROM materials');
$r2 = $check2->fetch_assoc();
if (intval($r2['c']) === 0) {
  // No real files shipped with this setup; insert sample metadata pointing to a placeholder
  $conn->query("INSERT INTO materials (title, description, file_path) VALUES
    ('Sample Lesson 1','Intro lesson PDF','uploads/sample_lesson_1.pdf'),
    ('Robotics Guide','Robotics guide PDF','uploads/robotics_guide.pdf')");
  echo "Inserted sample materials (metadata only).\n";
}

echo "Done. If you need more sample data, edit db_setup.php or use the admin UI.";

?>
