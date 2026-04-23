<?php

$mysqli = new mysqli("127.0.0.1", "root", "", "tugas_3");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT npm, first_name, email FROM users LIMIT 10");

echo "Sample NPM Format:\n";
echo str_repeat("-", 70) . "\n";
echo "NPM        | First Name | Email\n";
echo str_repeat("-", 70) . "\n";

while ($row = $result->fetch_assoc()) {
    printf("%-10s | %-20s | %s\n", $row['npm'], $row['first_name'], $row['email']);
}

echo str_repeat("-", 70) . "\n";

$count = $mysqli->query("SELECT COUNT(*) as total FROM users")->fetch_assoc();
echo "\nTotal Users: " . $count['total'] . "\n";

$tables = ['bookshelfs', 'categories', 'books', 'loans', 'loan_details', 'returns'];
echo "\nData Summary:\n";
foreach ($tables as $table) {
    $cnt = $mysqli->query("SELECT COUNT(*) as total FROM $table")->fetch_assoc();
    echo "- " . ucfirst($table) . ": " . $cnt['total'] . "\n";
}

$mysqli->close();

