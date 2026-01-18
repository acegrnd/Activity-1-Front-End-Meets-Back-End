<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_student";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit();
}

$response = ['status' => 'error', 'message' => 'An unknown error occurred'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if (empty($name) || empty($email) || empty($course)) {
        $response['message'] = 'Please fill in all fields.';
    } else {

        $checkSql = "SELECT stud_email FROM tbl_students WHERE stud_email = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $response['message'] = 'Existing email, please try another.';
        } else {

            $insertSql = "INSERT INTO tbl_students (stud_name, stud_email, stud_course) VALUES (?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("sss", $name, $email, $course);

            if ($insertStmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Registration Successful!';
            } else {
                $response['message'] = 'Error saving data.';
            }

            $insertStmt->close();
        }

        $checkStmt->close();
    }
}

$conn->close();
echo json_encode($response);
?>
