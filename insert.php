<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// DB Connection
$conn = new mysqli("localhost", "root", "", "json");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Read JSON body from fetch()
$raw  = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data || !isset($data['employees'])) {
    echo json_encode(["success" => false, "message" => "Invalid JSON data"]);
    exit();
}

$department = $conn->real_escape_string($data['department_name']);
$city       = "Cebu";
$inserted   = 0;
$errors     = [];

foreach ($data['employees'] as $emp) {
    $emp_json = $conn->real_escape_string(json_encode($emp));

    $sql = "INSERT INTO city_department_employees (city_name, department_name, employee_details)
            VALUES ('$city', '$department', '$emp_json')";

    if ($conn->query($sql) === TRUE) {
        $inserted++;
    } else {
        $errors[] = $conn->error;
    }
}

if ($inserted > 0) {
    echo json_encode([
        "success"  => true,
        "message"  => "$inserted record(s) inserted successfully!",
        "inserted" => $inserted
    ]);
} else {
    echo json_encode([
        "success"  => false,
        "message"  => "Insert failed: " . implode(", ", $errors)
    ]);
}

$conn->close();
?>