<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM students";
if ($search) {
    $query .= " WHERE student_id LIKE :search 
                OR first_name LIKE :search 
                OR last_name LIKE :search 
                OR email LIKE :search 
                OR course LIKE :search";
}
$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);
if ($search) {
    $searchParam = "%{$search}%";
    $stmt->bindParam(':search', $searchParam);
}
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Additional style to ensure Clear button is visible */
        .clear-btn {
            background: #6b7280 !important;
            color: white !important;
            border: none !important;
            cursor: pointer !important;
        }
        .clear-btn:hover {
            background: #4b5563 !important;
        }
    </style>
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
            <h1>Student Management System</h1>
            <p>Manage your students efficiently</p>
        </div>

        <!-- Search with Clear button beside Search -->
        <div class="card">
            <form method="GET" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <input type="text" name="search" placeholder="Search by ID, name, email, or course..." 
                       value="<?php echo htmlspecialchars($search); ?>" style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <button type="submit" style="background: #6366f1; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer;">🔍 Search</button>
                <button type="button" onclick="window.location.href='index.php'" style="background: #6b7280; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer;">✖ Clear</button>
            </form>
        </div>

        <!-- Students Table -->
        <div class="card">
            <div class="table-container">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f3f4f6;">
                            <th style="padding: 12px; text-align: left;">Student ID</th>
                            <th style="padding: 12px; text-align: left;">Full Name</th>
                            <th style="padding: 12px; text-align: left;">Email</th>
                            <th style="padding: 12px; text-align: left;">Course</th>
                            <th style="padding: 12px; text-align: left;">Year Level</th>
                            <th style="padding: 12px; text-align: left;">GPA</th>
                            <th style="padding: 12px; text-align: left;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($students) > 0): ?>
                            <?php foreach ($students as $student): ?>
                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                <td style="padding: 12px;"><?php echo htmlspecialchars($student['student_id']); ?></td>
                                <td style="padding: 12px;"><strong><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></strong></td>
                                <td style="padding: 12px;"><?php echo htmlspecialchars($student['email']); ?></td>
                                <td style="padding: 12px;"><?php echo htmlspecialchars($student['course']); ?></td>
                                <td style="padding: 12px;"><?php echo $student['year_level']; ?>th</td>
                                <td style="padding: 12px;"><?php echo $student['gpa']; ?></td>
                                <td style="padding: 12px; white-space: nowrap;">
                                    <a href="view.php?id=<?php echo $student['id']; ?>" style="display: inline-block; background: #3b82f6; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; margin: 0 2px; font-size: 12px;">View</a>
                                    <a href="edit.php?id=<?php echo $student['id']; ?>" style="display: inline-block; background: #10b981; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; margin: 0 2px; font-size: 12px;">Edit</a>
                                    <a href="delete.php?id=<?php echo $student['id']; ?>" style="display: inline-block; background: #ef4444; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; margin: 0 2px; font-size: 12px;" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="padding: 40px; text-align: center;">No students found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>