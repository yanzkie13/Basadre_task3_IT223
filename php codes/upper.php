<?php
include 'db.php';

$result = $conn->query(
    "SELECT UPPER(first_name) AS name FROM employees"
);

while ($row = $result->fetch_assoc()) {
    echo $row['name'] . "<br>";
}
