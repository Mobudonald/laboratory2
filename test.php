<?php
include 'db_conn.php';

if (isset($conn)) {
    echo "SUCCESS: The variable \$conn exists!";
    if ($conn->ping()) {
        echo "<br>SUCCESS: The database is connected!";
    }
} else {
    echo "ERROR: The variable \$conn is missing. Check db_conn.php";
}
?>