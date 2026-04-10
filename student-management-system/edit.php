<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? $_GET['id'] : die('Student ID required');

// Fetch student data
$query = "SELECT * FROM students WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header('Location: index.php?error=Student not found');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $gpa = $_POST['gpa'];
    
    try {
        $query = "UPDATE students SET 
                  first_name = :first_name,
                  last_name = :last_name,
                  email = :email,
                  phone = :phone,
                  course = :course,
                  year_level = :year_level,
                  gpa = :gpa
                  WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':first_name' => $first_name,
            ':last_name' => $last_name,
            ':email' => $email,
            ':phone' => $phone,
            ':course' => $course,
            ':year_level' => $year_level,
            ':gpa' => $gpa,
            ':id' => $id
        ]);
        header('Location: index.php?msg=Student updated successfully');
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
    <title>Edit Student</title>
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
            <h1>Edit Student: <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h1>
            <a href="index.php" class="btn">← Back to Dashboard</a>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="">
                <div class="grid">
                    <div class="form-group">
                        <label>Student ID</label>
                        <input type="text" value="<?php echo htmlspecialchars($student['student_id']); ?>" disabled>
                        <small>Student ID cannot be edited</small>
                    </div>
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Course *</label>
                        <select name="course" required>
                            <option value="Computer Science" <?php echo $student['course'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                            <option value="Information Technology" <?php echo $student['course'] == 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                            <option value="Computer Engineering" <?php echo $student['course'] == 'Computer Engineering' ? 'selected' : ''; ?>>Computer Engineering</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Year Level</label>
                        <select name="year_level">
                            <?php for($i = 1; $i <= 4; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo $student['year_level'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>th Year</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>GPA</label>
                        <input type="number" name="gpa" step="0.01" min="0" max="4" value="<?php echo $student['gpa']; ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">💾 Update Student</button>
            </form>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>