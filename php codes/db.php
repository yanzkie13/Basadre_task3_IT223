<?php
$conn = new mysqli("localhost", "root", "", "employees_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
