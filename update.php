<?php 
include 'db_conn.php'; 

// 1. SECURITY CHECK: Move this to the top
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header("Location: index.php");
    exit();
}

// 2. Fetch current data to fill the form
$sql = "SELECT students.*, enrollments.course_name 
        FROM `students` 
        JOIN `enrollments` ON students.student_id = enrollments.student_id 
        WHERE students.student_id = $id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    header("Location: index.php");
    exit();
}

// 3. Handle the Update Logic
if (isset($_POST['update'])) {
    $fn = $_POST['fname']; 
    $ln = $_POST['lname']; 
    $em = $_POST['email']; 
    $cn = $_POST['course'];
    
    // Update Students table
    $conn->query("UPDATE students SET first_name='$fn', last_name='$ln', email='$em' WHERE student_id=$id");
    // Update Enrollments table
    $conn->query("UPDATE enrollments SET course_name='$cn' WHERE student_id=$id");
    
    header("Location: index.php?update=success");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student | Cellona</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header class="hero">
        <div class="hero-content">
            <h1>Update Student Record</h1>
            <p>Modify the details for <strong><?php echo $row['first_name'] . " " . $row['last_name']; ?></strong>.</p>
            
            <div class="enroll-card">
                <form method="POST">
                    <div class="input-group">
                        <input type="text" name="fname" value="<?php echo $row['first_name']; ?>" placeholder="First Name" required>
                        <input type="text" name="lname" value="<?php echo $row['last_name']; ?>" placeholder="Last Name" required>
                    </div>
                    <input type="email" name="email" value="<?php echo $row['email']; ?>" placeholder="Email Address" required>
                    
                    <select name="course" required>
                        <option value="Information Technology" <?php if($row['course_name'] == 'Information Technology') echo 'selected'; ?>>Information Technology</option>
                        <option value="Computer Science" <?php if($row['course_name'] == 'Computer Science') echo 'selected'; ?>>Computer Science</option>
                        <option value="Information Science" <?php if($row['course_name'] == 'Information Science') echo 'selected'; ?>>Information Science</option>
                        <option value="Multimedia Arts" <?php if($row['course_name'] == 'Multimedia Arts') echo 'selected'; ?>>Multimedia Arts</option>
                        <option value="Game Development" <?php if($row['course_name'] == 'Game Development') echo 'selected'; ?>>Game Development</option>
                        <option value="Animation" <?php if($row['course_name'] == 'Animation') echo 'selected'; ?>>Animation</option>
                    </select>
                    
                    <button type="submit" name="update" class="btn-enroll">Save Changes</button>
                    <a href="index.php" style="display: block; margin-top: 15px; color: #64748b; text-decoration: none; font-size: 0.9rem;">Cancel and Go Back</a>
                </form>
            </div>
        </div>
    </header>
</body>
</html>