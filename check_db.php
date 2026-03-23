<?php
mysqli_report(MYSQLI_REPORT_OFF);
include dirname(__FILE__) . '/database/db.php';
echo "Host: " . DB_HOST . "\n";
echo "User: " . DB_USER . "\n";
echo "DB: " . DB_NAME . "\n";

if ($conn->connect_error) {
    echo "Connection failed: " . $conn->connect_error . "\n";
    // Try without DB name to see if we can connect to the server at least
    $conn2 = @new mysqli(DB_HOST, DB_USER, DB_PASS, '', 3306);
    if ($conn2->connect_error) {
         echo "Connection to server (3306) failed: " . $conn2->connect_error . "\n";
    } else {
         echo "Connected to server (3306) successfully!\n";
    }
} else {
    echo "Connected successfully to " . DB_NAME . "\n";
}
?>
