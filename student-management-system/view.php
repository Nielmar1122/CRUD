<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? $_GET['id'] : die('Student ID required');

$query = "SELECT * FROM students WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header('Location: index.php?error=Student not found');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student - <?php echo htmlspecialchars($student['first_name']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <h1><i class="fas fa-user-graduate"></i> Student Profile</h1>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="index.php" class="btn"><i class="fas fa-arrow-left"></i> Back</a>
                    <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn-action btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="delete.php?id=<?php echo $student['id']; ?>" class="btn-action btn-delete" 
                       onclick="return confirm('Are you sure you want to delete this student?')">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="profile-name">
                    <h2><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h2>
                    <p><?php echo htmlspecialchars($student['student_id']); ?></p>
                </div>
            </div>

            <div class="details-grid">
                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-envelope"></i></div>
                    <div class="detail-content">
                        <label>Email Address</label>
                        <p><?php echo htmlspecialchars($student['email']); ?></p>
                    </div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-phone"></i></div>
                    <div class="detail-content">
                        <label>Phone Number</label>
                        <p><?php echo htmlspecialchars($student['phone']) ?: 'Not provided'; ?></p>
                    </div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="detail-content">
                        <label>Course</label>
                        <p><?php echo htmlspecialchars($student['course']); ?></p>
                    </div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="detail-content">
                        <label>Year Level</label>
                        <p><?php echo $student['year_level']; ?>th Year</p>
                    </div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-star"></i></div>
                    <div class="detail-content">
                        <label>GPA</label>
                        <p class="gpa-value <?php 
                            if($student['gpa'] <= 1.5) echo 'gpa-excellent';
                            elseif($student['gpa'] <= 2.5) echo 'gpa-good';
                            elseif($student['gpa'] <= 3.5) echo 'gpa-average';
                            else echo 'gpa-poor';
                        ?>"><?php echo $student['gpa']; ?></p>
                    </div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-clock"></i></div>
                    <div class="detail-content">
                        <label>Registered On</label>
                        <p><?php echo date('F j, Y', strtotime($student['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            padding-bottom: 2rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--border);
        }
        
        .profile-avatar {
            font-size: 5rem;
            color: var(--accent);
        }
        
        .profile-name h2 {
            margin: 0;
            font-size: 1.75rem;
        }
        
        .profile-name p {
            margin: 0.5rem 0 0;
            color: var(--text-secondary);
            font-family: monospace;
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .detail-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background: var(--bg-primary);
            border-radius: 12px;
            transition: transform 0.2s;
        }
        
        .detail-card:hover {
            transform: translateY(-2px);
        }
        
        .detail-icon {
            font-size: 2rem;
            color: var(--accent);
        }
        
        .detail-content {
            flex: 1;
        }
        
        .detail-content label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
            margin-bottom: 0.25rem;
        }
        
        .detail-content p {
            margin: 0;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .gpa-value {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .detail-card {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <script src="js/main.js"></script>
</body>
</html>