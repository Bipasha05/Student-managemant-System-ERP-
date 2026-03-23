<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$port = 3307;

$conn = new mysqli($host, $user, $pass, '', $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully to MySQL on port 3307.\n";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS student_management";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists.\n";
} else {
    die("Error creating database: " . $conn->error);
}

$conn->select_db('student_management');

// Read and execute SQL file
$sqlFile = dirname(__FILE__) . '/database/Database.sql';
$queries = file_get_contents($sqlFile);

// Split queries by semicolon (simplified, might need better logic for complex SQL)
$queryArray = explode(';', $queries);

foreach ($queryArray as $query) {
    $query = trim($query);
    if (!empty($query)) {
        if ($conn->query($query) === TRUE) {
            // echo "Query executed successfully.\n";
        } else {
            echo "Error executing query: " . $conn->error . "\nQuery: " . substr($query, 0, 50) . "...\n";
        }
    }
}

echo "Database import completed.\n";
$conn->close();
?>
