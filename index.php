<?php 
include 'db_conn.php'; 

// 1. CREATE logic
if (isset($_POST['add'])) {
    $fn = $_POST['fname']; 
    $ln = $_POST['lname']; 
    $em = $_POST['email']; 
    $cn = $_POST['course'];
    
    $sql1 = "INSERT INTO students (first_name, last_name, email) VALUES ('$fn', '$ln', '$em')";
    if ($conn->query($sql1)) {
        $last_id = $conn->insert_id;
        $sql2 = "INSERT INTO enrollments (student_id, course_name) VALUES ('$last_id', '$cn')";
        $conn->query($sql2);
    }
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Training Center | Cellona</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header class="hero">
        <div class="hero-content">
            <h1>Start Your Journey</h1>
            <p>Enroll in our professional training courses today.</p>
            
            <div class="enroll-card">
                <form method="POST">
                    <div class="input-group">
                        <input type="text" name="fname" placeholder="First Name" required>
                        <input type="text" name="lname" placeholder="Last Name" required>
                    </div>

                    <input type="email" name="email" placeholder="Email Address" required>
                    
                    <select name="course" required>
                        <option value="" disabled selected>Select a Course</option>
                        <option value="Information Technology">Information Technology</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Information Science">Information Science</option>
                        <option value="Multimedia Arts">Multimedia Arts</option>
                        <option value="Game Development">Game Development</option>
                        <option value="Animation">Animation</option>
                    </select>

                    <button type="submit" name="add" class="btn-enroll">Enroll Now</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if(isset($_GET['update'])): ?>
            <div class="alert-update">Update Successful!</div>
        <?php endif; ?>

        <div class="list-header">
            <h2>Enrolled Students List</h2>
            <div class="counter-badge">
                <?php 
                    $count = $conn->query("SELECT enrollment_id FROM enrollments");
                    echo $count ? $count->num_rows : 0;
                ?> Total Students
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Student Name & Email</th>
                        <th>Course</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT students.*, enrollments.course_name 
                                         FROM students 
                                         JOIN enrollments ON students.student_id = enrollments.student_id 
                                         ORDER BY students.student_id DESC");

                    if ($res && $res->num_rows > 0) {
                        while ($row = $res->fetch_assoc()) {
                            ?>
                            <tr>
                                <td>
                                    <strong><?php echo $row['first_name'] . " " . $row['last_name']; ?></strong><br>
                                    <small style="color: #64748b;"><?php echo $row['email']; ?></small>
                                </td>
                                <td><span class='course-tag'><?php echo $row['course_name']; ?></span></td>
                                <td style="text-align: center;">
                                    <a href="update.php?id=<?php echo $row['student_id']; ?>" class="btn-action btn-edit">Edit</a>
                                    <a href="delete.php?id=<?php echo $row['student_id']; ?>" 
                                       class="btn-action btn-delete" 
                                       onclick="return confirm('Remove this student?')">Delete</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align:center;'>No records found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>