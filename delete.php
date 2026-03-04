<?php
include 'db_conn.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete query
    // Note: If you have a Foreign Key with ON DELETE CASCADE, 
    // deleting from 'students' will automatically remove the 'enrollments' record.
    $sql = "DELETE FROM students WHERE student_id = $id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back with a success flag
        header("Location: index.php?delete=success");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>