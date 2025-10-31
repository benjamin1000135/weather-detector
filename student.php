<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "student1";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create tables if they don't exist
$createTables = [
    "users" => "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE (username, email)
    )",
    "students" => "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        school VARCHAR(100) NOT NULL,
        class VARCHAR(50) NOT NULL,
        amount DECIMAL(10, 2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "teachers" => "CREATE TABLE IF NOT EXISTS teachers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        subject VARCHAR(100) NOT NULL,
        location VARCHAR(255) DEFAULT NULL,
        class VARCHAR(50) DEFAULT NULL,
        salary DECIMAL(10, 2) DEFAULT NULL
    )",
    "schools" => "CREATE TABLE IF NOT EXISTS schools (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        location VARCHAR(100) NOT NULL,
        headmaster VARCHAR(255) DEFAULT NULL,
        trade VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "deleted_students" => "CREATE TABLE IF NOT EXISTS deleted_students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT,
        name VARCHAR(100) NOT NULL,
        school VARCHAR(100) NOT NULL,
        class VARCHAR(50) NOT NULL,
        amount DECIMAL(10, 2) NOT NULL,
        created_at TIMESTAMP,
        deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE SET NULL
    )",
    "history" => "CREATE TABLE IF NOT EXISTS history (
        id INT AUTO_INCREMENT PRIMARY KEY,
        action VARCHAR(50) NOT NULL,
        details TEXT,
        record_type ENUM('Student', 'Teacher', 'Transaction') DEFAULT NULL,
        original_id INT,
        school_id INT,
        location VARCHAR(255),
        class VARCHAR(50),
        amount DECIMAL(10, 2),
        salary DECIMAL(10, 2),
        created_at TIMESTAMP,
        deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE SET NULL
    )",
    "actions_log" => "CREATE TABLE IF NOT EXISTS actions_log (
        id INT AUTO_INCREMENT PRIMARY KEY,
        action_type VARCHAR(50) NOT NULL,
        student_id INT,
        name VARCHAR(100),
        school VARCHAR(100),
        class VARCHAR(50),
        amount DECIMAL(10, 2),
        action_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE SET NULL
    )"
];

foreach ($createTables as $table => $sql) {
    if (!$conn->query($sql)) {
        die("Error creating table $table: " . $conn->error);
    }
}

// Initialize session variables
if (!isset($_SESSION['teacher_count'])) $_SESSION['teacher_count'] = 0;
if (!isset($_SESSION['school_count'])) $_SESSION['school_count'] = 0;
if (!isset($_SESSION['total_income'])) $_SESSION['total_income'] = 0;
if (!isset($_SESSION['notification_count'])) $_SESSION['notification_count'] = 0;

// Sync session counts
$result = $conn->query("SELECT COUNT(*) as count FROM teachers");
$_SESSION['teacher_count'] = $result ? $result->fetch_assoc()['count'] : 0;
$result = $conn->query("SELECT COUNT(*) as count FROM schools");
$_SESSION['school_count'] = $result ? $result->fetch_assoc()['count'] : 0;
$result = $conn->query("SELECT SUM(amount) AS total FROM students");
$_SESSION['total_income'] = $result->fetch_assoc()['total'] ?? 0;

// Validate student input
function validateStudentInput($data) {
    $errors = [];
    $data = array_map('trim', $data);
    if (empty($data['name']) || !preg_match('/^[a-zA-Z\s]+$/', $data['name'])) $errors[] = "Name must contain only letters and spaces.";
    if (empty($data['school']) || !preg_match('/^[a-zA-Z\s]+$/', $data['school'])) $errors[] = "School must contain only letters and spaces.";
    if (empty($data['class']) || !preg_match('/^[a-zA-Z0-9\s]+$/', $data['class'])) $errors[] = "Class must contain only letters, numbers, and spaces.";
    if (empty($data['amount']) || !is_numeric($data['amount']) || $data['amount'] < 0) $errors[] = "Amount must be a positive number.";
    return $errors;
}

// Handle form submissions
$errors = [];
$success_message = '';
$edit_student = null;
$search_query = isset($_GET['search']) ? trim($conn->real_escape_string($_GET['search'])) : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    if (isset($_POST['name'], $_POST['school'], $_POST['class'], $_POST['amount'])) {
        $data = [
            'name' => $_POST['name'],
            'school' => $_POST['school'],
            'class' => $_POST['class'],
            'amount' => floatval($_POST['amount'])
        ];
        $errors = validateStudentInput($data);

        if (empty($errors)) {
            if (isset($_POST['update_id'])) {
                $update_id = (int)$_POST['update_id'];
                $stmt = $conn->prepare("SELECT amount FROM students WHERE id = ?");
                $stmt->bind_param("i", $update_id);
                $stmt->execute();
                $current_amount = $stmt->get_result()->fetch_assoc()['amount'] ?? 0;
                $stmt->close();
                $_SESSION['total_income'] = max(0, $_SESSION['total_income'] - $current_amount + $data['amount']);
                $stmt = $conn->prepare("UPDATE students SET name = ?, school = ?, class = ?, amount = ? WHERE id = ?");
                $stmt->bind_param("sssdi", $data['name'], $data['school'], $data['class'], $data['amount'], $update_id);
                if ($stmt->execute()) {
                    $conn->query("INSERT INTO actions_log (action_type, student_id, name, school, class, amount) VALUES ('update', $update_id, '$data[name]', '$data[school]', '$data[class]', $data[amount])");
                    $conn->query("INSERT INTO history (action, details, record_type, original_id, name, school_id, class, amount) VALUES ('update', 'Student ID $update_id updated', 'Student', $update_id, '$data[name]', (SELECT id FROM schools WHERE name = '$data[school]' LIMIT 1), '$data[class]', $data[amount])");
                    $_SESSION['notification_count'] += 1;
                    $success_message = "Student updated successfully!";
                }
                $stmt->close();
            } else {
                $stmt = $conn->prepare("INSERT INTO students (name, school, class, amount) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssd", $data['name'], $data['school'], $data['class'], $data['amount']);
                if ($stmt->execute()) {
                    $student_id = $conn->insert_id;
                    $conn->query("INSERT INTO actions_log (action_type, student_id, name, school, class, amount) VALUES ('add', $student_id, '$data[name]', '$data[school]', '$data[class]', $data[amount])");
                    $conn->query("INSERT INTO history (action, details, record_type, original_id, name, school_id, class, amount) VALUES ('add', 'Student ID $student_id added', 'Student', $student_id, '$data[name]', (SELECT id FROM schools WHERE name = '$data[school]' LIMIT 1), '$data[class]', $data[amount])");
                    $_SESSION['total_income'] += $data['amount'];
                    $_SESSION['notification_count'] += 1;
                    $success_message = "Student added successfully!";
                }
                $stmt->close();
            }
        }
    }

    if (isset($_POST['delete_id'])) {
        $delete_id = (int)$_POST['delete_id'];
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $_SESSION['total_income'] = max(0, $_SESSION['total_income'] - $row['amount']);
            $insertStmt = $conn->prepare("INSERT INTO deleted_students (student_id, name, school, class, amount, created_at) VALUES (?, ?, ?, ?, ?, ?)");
            $insertStmt->bind_param("isssds", $row['id'], $row['name'], $row['school'], $row['class'], $row['amount'], $row['created_at']);
            $insertStmt->execute();
            $conn->query("INSERT INTO actions_log (action_type, student_id, name, school, class, amount) VALUES ('delete', $delete_id, '$row[name]', '$row[school]', '$row[class]', $row[amount])");
            $conn->query("INSERT INTO history (action, details, record_type, original_id, name, school_id, class, amount) VALUES ('delete', 'Student ID $delete_id deleted', 'Student', $delete_id, '$row[name]', (SELECT id FROM schools WHERE name = '$row[school]' LIMIT 1), '$row[class]', $row[amount])");
            $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
            $stmt->bind_param("i", $delete_id);
            $stmt->execute();
            $_SESSION['notification_count'] += 1;
            $success_message = "Student deleted successfully!";
        }
        $stmt->close();
        $insertStmt->close();
    }
}

// Fetch data
$students_result = null;
$teachers_result = $conn->query("SELECT * FROM teachers ORDER BY id DESC LIMIT 5");
$schools_result = $conn->query("SELECT * FROM schools ORDER BY id DESC LIMIT 5");
$deleted_students_result = $conn->query("SELECT * FROM deleted_students ORDER BY id DESC LIMIT 5");
$history_result = $conn->query("SELECT h.*, s.name AS school_name FROM history h LEFT JOIN schools s ON h.school_id = s.id ORDER BY h.deleted_at DESC LIMIT 5");
$actions_log_result = $conn->query("SELECT * FROM actions_log ORDER BY action_date DESC LIMIT 5");
$student_count = $conn->query("SELECT (SELECT COUNT(*) FROM students) + (SELECT COUNT(*) FROM deleted_students) AS count")->fetch_assoc()['count'];
$teacher_count = $_SESSION['teacher_count'];
$school_count = $_SESSION['school_count'];

if ($search_query) {
    $search_query = "%" . $conn->real_escape_string($search_query) . "%";
    $sql = "SELECT * FROM students WHERE name LIKE ? OR school LIKE ? OR class LIKE ? ORDER BY id DESC LIMIT 5";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $search_query, $search_query, $search_query);
    $stmt->execute();
    $students_result = $stmt->get_result();
    $stmt->close();
} else {
    $students_result = $conn->query("SELECT * FROM students ORDER BY id DESC LIMIT 5");
}

if (isset($_GET['edit_id']) && is_numeric($_GET['edit_id'])) {
    $edit_student = $conn->query("SELECT * FROM students WHERE id = " . (int)$_GET['edit_id'])->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOLLAR Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #dc3545;
            --secondary: #6c757d;
            --accent: #28a745;
            --light-bg: #f8f9fa;
            --white: #ffffff;
            --danger: #dc3545;
            --search-bg: #f0f2f5;
            --hover-bg: #e9ecef;
            --card-border: #dee2e6;
            --card-gradient-start: #ffffff;
            --card-gradient-end: #e6f0fa;
            --notification-bg: #ff4444;
            --error: #dc3545;
            --success: #28a745;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { min-height: 100vh; background: var(--light-bg); overflow-x: hidden; }
        .btn { background: var(--primary); color: var(--white); padding: 8px 16px; border-radius: 5px; border: none; cursor: pointer; transition: all 0.3s; }
        .btn:hover { background: var(--white); color: var(--primary); border: 2px solid var(--primary); }
        .btn-danger { background: var(--danger); }
        .btn-danger:hover { color: var(--danger); border: 2px solid var(--danger); }
        .btn-edit { background: #17a2b8; }
        .btn-edit:hover { color: #17a2b8; border: 2px solid #17a2b8; }
        .back-btn { background: var(--success); color: var(--white); padding: 10px 20px; border-radius: 5px; border: none; transition: all 0.3s; }
        .back-btn:hover { background: #218838; border: 2px solid var(--success); }

        .side-menu { position: fixed; top: 0; left: 0; background: var(--primary); width: 250px; min-height: 100vh; padding: 20px 0; transition: width 0.3s; z-index: 1000; }
        .side-menu.collapsed { width: 70px; }
        .side-menu ul li { font-size: 16px; padding: 12px 20px; color: var(--white); display: flex; align-items: center; cursor: pointer; transition: all 0.3s; }
        .side-menu ul li i { margin-right: 15px; font-size: 18px; }
        .side-menu ul li span { transition: opacity 0.3s; }
        .side-menu.collapsed ul li span { opacity: 0; }
        .side-menu ul li:hover { background: var(--white); color: var(--primary); padding-left: 25px; }
        .brand-name { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 20px; padding: 10px; }
        .brand-name i { font-size: 28px; }
        .brand-name h1 { font-size: 20px; }

        .container { margin-left: 250px; padding: 20px; transition: margin-left 0.3s; }
        .container.collapsed { margin-left: 70px; }
        .header { height: 10vh; display: flex; align-items: center; padding: 0 20px; background: var(--white); box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: fixed; width: calc(100% - 250px); top: 0; z-index: 900; transition: width 0.3s; }
        .container.collapsed .header { width: calc(100% - 70px); }
        .nav { width: 100%; display: flex; justify-content: space-between; }
        .dashboard1 { cursor: pointer; }
        .dashboard1 h1 { font-size: 22px; color: var(--primary); display: flex; align-items: center; gap: 10px; }
        .dashboard1 h1 i { transition: transform 0.3s; }
        .dashboard1.collapsed h1 i { transform: rotate(180deg); }
        .search-container { position: absolute; left: 50%; transform: translateX(-50%); }
        .search-container form { position: relative; }
        .search-container input { padding: 10px 40px 10px 15px; border: 2px solid var(--primary); border-radius: 5px; width: 300px; background: var(--search-bg); }
        .search-container button { position: absolute; right: 5px; top: 50%; transform: translateY(-50%); background: var(--primary); border: none; color: var(--white); padding: 8px; border-radius: 3px; }
        .search-container button:hover { background: var(--accent); }
        .search-container .clear-btn { right: 45px; background: var(--secondary); }
        .search-container .clear-btn:hover { background: var(--accent); }
        .user { display: flex; align-items: center; }
        .user img { width: 40px; height: 40px; border-radius: 50%; margin-left: 15px; }
        .notification { position: relative; margin-left: 20px; cursor: pointer; }
        .notification .icon-circle { width: 40px; height: 40px; border-radius: 50%; background: var(--white); display: flex; justify-content: center; align-items: center; border: 2px solid var(--primary); }
        .notification i { font-size: 20px; color: var(--primary); }
        .notification .badge { top: -5px; left: 25px; background: var(--notification-bg); color: var(--white); width: 18px; height: 18px; font-size: 12px; border-radius: 50%; display: flex; justify-content: center; align-items: center; }
        .notification-panel { display: none; position: absolute; top: 100%; right: 0; width: 300px; background: var(--white); border: 1px solid var(--card-border); border-radius: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 10px; z-index: 1001; max-height: 300px; overflow-y: auto; }
        .notification-panel.active { display: block; }
        .notification-item { padding: 5px 10px; border-bottom: 1px solid var(--hover-bg); }
        .notification-item:last-child { border-bottom: none; }

        .content { margin-top: 10vh; padding: 20px; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card { background: linear-gradient(135deg, var(--card-gradient-start), var(--card-gradient-end)); padding: 20px; border: 1px solid var(--card-border); border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .card i { font-size: 40px; color: var(--accent); margin-bottom: 10px; }
        .card h1 { font-size: 28px; margin-bottom: 5px; }
        .card h3 { font-size: 16px; }

        .add-student-form { background: var(--white); padding: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); border-radius: 10px; margin-bottom: 30px; }
        .add-student-form .title { border-bottom: 2px solid var(--secondary); padding-bottom: 10px; margin-bottom: 20px; }
        .add-student-form form { display: flex; flex-direction: column; gap: 15px; }
        .add-student-form input { padding: 10px; border: 2px solid var(--primary); border-radius: 5px; font-size: 16px; }
        .add-student-form button { background: var(--primary); color: var(--white); padding: 10px; border-radius: 5px; border: none; transition: background 0.3s; }
        .add-student-form button:hover { background: var(--accent); }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; }
        .modal-content { background: var(--white); padding: 20px; border-radius: 10px; width: 90%; max-width: 500px; position: relative; animation: fadeIn 0.3s; }
        .modal-content button { position: absolute; top: 10px; right: 10px; background: var(--danger); color: var(--white); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .tables-section { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .table-container { background: var(--white); padding: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); border-radius: 10px; }
        .title h2 { color: var(--primary); font-size: 20px; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 10px; border-bottom: 1px solid var(--hover-bg); }
        table th { background: var(--primary); color: var(--white); }
        table tr:hover { background: var(--hover-bg); }
        .chart-container { height: 200px; margin-top: 20px; }

        .error { color: var(--error); margin-bottom: 10px; }
        .success-message { color: var(--success); margin-bottom: 15px; font-weight: 500; }

        @media (max-width: 768px) {
            .side-menu { width: 70px; }
            .container { margin-left: 70px; }
            .header { width: calc(100% - 70px); }
            .cards, .tables-section { grid-template-columns: 1fr; }
            .search-container { display: none; }
            table th, table td { padding: 8px; font-size: 14px; }
            .btn { padding: 6px 12px; font-size: 14px; }
            .modal-content { width: 95%; }
        }
    </style>
</head>
<body>
    <div class="side-menu" id="sidebar">
        <div class="brand-name">
            <i class="fas fa-graduation-cap"></i>
            <h1>DOLLAR</h1>
        </div>
        <ul>
            <li class="active"><i class="fas fa-home"></i><span>Home</span></li>
            <?php if ($_SESSION['user_role'] == 'admin'): ?>
                <li><i class="fas fa-cog"></i><span>Settings</span></li>
                <li><i class="fas fa-list"></i><span>View All</span></li>
            <?php endif; ?>
            <li><i class="fas fa-user-graduate"></i><span>Students</span></li>
            <li><i class="fas fa-school"></i><span>Schools</span></li>
            <li><i class="fas fa-bell"></i><span>Notifications</span></li>
            <li><i class="fas fa-history"></i><span>History</span></li>
            <li><i class="fas fa-dollar-sign"></i><span>Income</span></li>
            <li><i class="fas fa-question-circle"></i><span>Help</span></li>
        </ul>
    </div>

    <div class="container" id="main-container">
        <div class="header">
            <div class="nav">
                <div class="dashboard1" onclick="toggleSidebar()">
                    <h1><i class="fas fa-bars"></i> Dashboard</h1>
                </div>
                <div class="search-container">
                    <form id="searchForm" method="GET">
                        <input type="text" name="search" id="searchInput" placeholder="Search by name, school, or class..." value="<?php echo htmlspecialchars($search_query ?? ''); ?>">
                        <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                        <?php if ($search_query): ?>
                            <button type="button" class="clear-btn" onclick="window.location.href='?';"><i class="fas fa-times"></i></button>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="user">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <div class="notification" onclick="toggleNotifications()">
                        <div class="icon-circle">
                            <i class="fas fa-bell"></i>
                        </div>
                        <?php if ($_SESSION['notification_count'] > 0): ?>
                            <span class="badge"><?php echo $_SESSION['notification_count']; ?></span>
                        <?php endif; ?>
                        <div class="notification-panel" id="notificationPanel">
                            <?php
                            $notifications = $conn->query("SELECT * FROM actions_log ORDER BY action_date DESC LIMIT 5");
                            while ($row = $notifications->fetch_assoc()) {
                                echo "<div class='notification-item'>" . htmlspecialchars($row['action_type']) . " - " . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['action_date']) . ")</div>";
                            }
                            ?>
                        </div>
                    </div>
                    <img src="mb.jpg" alt="User">
                </div>
            </div>
        </div>

        <div class="content">
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <p class="error"><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            <?php endif; ?>
            <?php if ($success_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <div class="cards">
                <div class="card">
                    <i class="fas fa-user-graduate"></i>
                    <h1><?php echo $student_count; ?></h1>
                    <h3>Students</h3>
                </div>
                <div class="card">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h1><?php echo $teacher_count; ?></h1>
                    <h3>Teachers</h3>
                </div>
                <div class="card">
                    <i class="fas fa-school"></i>
                    <h1><?php echo $school_count; ?></h1>
                    <h3>Schools</h3>
                </div>
                <div class="card">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h1>$<?php echo number_format($_SESSION['total_income'], 2); ?></h1>
                    <h3>Income</h3>
                </div>
            </div>

            <div class="add-student-form">
                <div class="title">
                    <h2><?php echo $edit_student ? 'Edit Student' : 'Add New Student'; ?></h2>
                </div>
                <button type="button" class="btn" onclick="openModal('add')">Add/Edit Student</button>
            </div>

            <div class="modal" id="addModal">
                <div class="modal-content">
                    <button type="button" class="btn btn-danger" onclick="closeModal('add')">X</button>
                    <form method="POST" onsubmit="return validateForm(event)">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <?php if ($edit_student): ?>
                            <input type="hidden" name="update_id" value="<?php echo htmlspecialchars($edit_student['id']); ?>">
                        <?php endif; ?>
                        <input type="text" name="name" placeholder="Name" value="<?php echo $edit_student ? htmlspecialchars($edit_student['name']) : ''; ?>" required>
                        <input type="text" name="school" placeholder="School" value="<?php echo $edit_student ? htmlspecialchars($edit_student['school']) : ''; ?>" required>
                        <input type="text" name="class" placeholder="Class" value="<?php echo $edit_student ? htmlspecialchars($edit_student['class']) : ''; ?>" required>
                        <input type="number" name="amount" placeholder="Amount" step="0.01" value="<?php echo $edit_student ? htmlspecialchars($edit_student['amount']) : ''; ?>" required>
                        <button type="submit"><?php echo $edit_student ? 'Update Student' : 'Add Student'; ?></button>
                    </form>
                </div>
            </div>

            <div class="tables-section">
                <div class="table-container">
                    <div class="title">
                        <h2>Active Students</h2>
                    </div>
                    <div class="chart-container">
                        <canvas id="studentChart"></canvas>
                    </div>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>School</th>
                            <th>Class</th>
                            <th>Amount</th>
                            <th>Options</th>
                        </tr>
                        <?php
                        if ($students_result && $students_result->num_rows > 0) {
                            while ($row = $students_result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['school']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['class']) . "</td>";
                                echo "<td>$" . number_format($row['amount'], 2) . "</td>";
                                echo "<td>";
                                echo "<a href='?edit_id=" . $row['id'] . "' class='btn btn-edit' onclick='openModal(\"add\")'>Edit</a>";
                                echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"Are you sure?\");'>";
                                echo "<input type='hidden' name='csrf_token' value='" . $_SESSION['csrf_token'] . "'>";
                                echo "<input type='hidden' name='delete_id' value='" . $row['id'] . "'>";
                                echo "<button type='submit' class='btn btn-danger'>Delete</button>";
                                echo "</form>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>" . ($search_query ? "No students found matching your search." : "No active students.") . "</td></tr>";
                        }
                        ?>
                    </table>
                </div>

                <div class="table-container">
                    <div class="title">
                        <h2>Teachers</h2>
                    </div>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Options</th>
                        </tr>
                        <?php if ($teachers_result && $teachers_result->num_rows > 0): ?>
                            <?php while ($row = $teachers_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                    <td><a href="#" class="btn btn-edit">Edit</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4">No teachers found.</td></tr>
                        <?php endif; ?>
                    </table>
                </div>

                <div class="table-container">
                    <div class="title">
                        <h2>Schools</h2>
                    </div>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Options</th>
                        </tr>
                        <?php if ($schools_result && $schools_result->num_rows > 0): ?>
                            <?php while ($row = $schools_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                                    <td><a href="#" class="btn btn-edit">Edit</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4">No schools found.</td></tr>
                        <?php endif; ?>
                    </table>
                </div>

                <div class="table-container">
                    <div class="title">
                        <h2>Deleted Students</h2>
                    </div>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>School</th>
                            <th>Class</th>
                            <th>Amount</th>
                            <th>Deleted At</th>
                        </tr>
                        <?php if ($deleted_students_result && $deleted_students_result->num_rows > 0): ?>
                            <?php while ($row = $deleted_students_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['school']); ?></td>
                                    <td><?php echo htmlspecialchars($row['class']); ?></td>
                                    <td>$<?php echo number_format($row['amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($row['deleted_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No deleted students found.</td></tr>
                        <?php endif; ?>
                    </table>
                </div>

                <div class="table-container">
                    <div class="title">
                        <h2>History</h2>
                    </div>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Action</th>
                            <th>Details</th>
                            <th>Record Type</th>
                            <th>Name</th>
                            <th>School</th>
                            <th>Class</th>
                            <th>Amount</th>
                            <th>Salary</th>
                            <th>Location</th>
                            <th>Timestamp</th>
                        </tr>
                        <?php if ($history_result && $history_result->num_rows > 0): ?>
                            <?php while ($row = $history_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['action']); ?></td>
                                    <td><?php echo htmlspecialchars($row['details']); ?></td>
                                    <td><?php echo htmlspecialchars($row['record_type'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['school_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['class'] ?? 'N/A'); ?></td>
                                    <td><?php echo $row['amount'] !== null ? '$' . number_format($row['amount'], 2) : 'N/A'; ?></td>
                                    <td><?php echo $row['salary'] !== null ? '$' . number_format($row['salary'], 2) : 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($row['location'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['deleted_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="11">No history records found.</td></tr>
                        <?php endif; ?>
                    </table>
                </div>

                <div class="table-container">
                    <div class="title">
                        <h2>Action Log</h2>
                    </div>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Action Type</th>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>School</th>
                            <th>Class</th>
                            <th>Amount</th>
                            <th>Action Date</th>
                        </tr>
                        <?php if ($actions_log_result && $actions_log_result->num_rows > 0): ?>
                            <?php while ($row = $actions_log_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['action_type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['student_id'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['school']); ?></td>
                                    <td><?php echo htmlspecialchars($row['class']); ?></td>
                                    <td>$<?php echo number_format($row['amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($row['action_date']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="8">No actions logged.</td></tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const container = document.getElementById('main-container');
            const dashboard = document.querySelector('.dashboard1');
            sidebar.classList.toggle('collapsed');
            container.classList.toggle('collapsed');
            dashboard.classList.toggle('collapsed');
        }

        function toggleNotifications() {
            const panel = document.getElementById('notificationPanel');
            panel.classList.toggle('active');
        }

        function openModal(type) {
            const modal = document.getElementById('addModal');
            modal.style.display = 'flex';
        }

        function closeModal(type) {
            const modal = document.getElementById('addModal');
            modal.style.display = 'none';
        }

        function validateForm(event) {
            event.preventDefault();
            const name = document.querySelector('input[name="name"]').value;
            const school = document.querySelector('input[name="school"]').value;
            const classInput = document.querySelector('input[name="class"]').value;
            const amount = document.querySelector('input[name="amount"]').value;

            if (!/^[a-zA-Z\s]+$/.test(name)) {
                alert('Name must contain only letters and spaces.');
                return false;
            }
            if (!/^[a-zA-Z\s]+$/.test(school)) {
                alert('School must contain only letters and spaces.');
                return false;
            }
            if (!/^[a-zA-Z0-9\s]+$/.test(classInput)) {
                alert('Class must contain only letters, numbers, and spaces.');
                return false;
            }
            if (isNaN(amount) || amount < 0) {
                alert('Amount must be a positive number.');
                return false;
            }
            event.target.submit();
            return true;
        }

        // Real-time updates
        function updateDashboard() {
            fetch('?action=update', { method: 'GET' })
                .then(response => response.json())
                .then(data => {
                    document.querySelector('.cards .card:nth-child(1) h1').textContent = data.student_count;
                    document.querySelector('.cards .card:nth-child(2) h1').textContent = data.teacher_count;
                    document.querySelector('.cards .card:nth-child(3) h1').textContent = data.school_count;
                    document.querySelector('.cards .card:nth-child(4) h1').textContent = '$' + data.total_income.toFixed(2);
                    $_SESSION['notification_count'] = data.notification_count;
                    if (data.notification_count > 0) {
                        document.querySelector('.badge').textContent = data.notification_count;
                    } else {
                        document.querySelector('.badge').style.display = 'none';
                    }
                });
        }
        setInterval(updateDashboard, 30000); // Update every 30 seconds

        // Chart.js setup
        const ctx = document.getElementById('studentChart').getContext('2d');
        const studentChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php
                    $labels = [];
                    $amounts = [];
                    $result = $conn->query("SELECT class, SUM(amount) as total FROM students GROUP BY class LIMIT 5");
                    while ($row = $result->fetch_assoc()) {
                        $labels[] = "'" . $row['class'] . "'";
                        $amounts[] = $row['total'];
                    }
                    echo json_encode($labels);
                ?>,
                datasets: [{
                    label: 'Total Amount by Class',
                    data: <?php echo json_encode($amounts); ?>,
                    backgroundColor: 'rgba(220, 53, 69, 0.6)',
                    borderColor: 'rgba(220, 53, 69, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>