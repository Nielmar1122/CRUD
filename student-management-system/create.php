<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $gpa = $_POST['gpa'];
    
    try {
        $query = "INSERT INTO students (student_id, first_name, last_name, email, phone, course, year_level, gpa) 
                  VALUES (:student_id, :first_name, :last_name, :email, :phone, :course, :year_level, :gpa)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':student_id' => $student_id,
            ':first_name' => $first_name,
            ':last_name' => $last_name,
            ':email' => $email,
            ':phone' => $phone,
            ':course' => $course,
            ':year_level' => $year_level,
            ':gpa' => $gpa
        ]);
        header('Location: index.php?msg=Student added successfully');
        exit();
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">🎓 SMS</a>
            <div class="nav-links">
                <a href="index.php">Dashboard</a>
                <a href="create.php">Add Student</a>
                <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h1>Add New Student</h1>
            <a href="index.php" class="btn">← Back to Dashboard</a>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="">
                <div class="grid">
                    <div class="form-group">
                        <label>Student ID *</label>
                        <input type="text" name="student_id" required placeholder="2024-0001">
                    </div>
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone">
                    </div>
                    <div class="form-group">
                        <label>Course *</label>
                        <select name="course" required>
                            <option value="">Select Course</option>
                            <option>Computer Science</option>
                            <option>Information Technology</option>
                            <option>Computer Engineering</option>
                            <option>Electrical Engineering</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Year Level</label>
                        <select name="year_level">
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>GPA</label>
                        <input type="number" name="gpa" step="0.01" min="0" max="4">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">➕ Add Student</button>
            </form>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>