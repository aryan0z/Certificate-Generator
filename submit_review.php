<?php
header('Content-Type: application/json');

if (
    !isset($_POST['reviewer_name']) ||
    !isset($_POST['experience_rating']) ||
    !isset($_POST['good_feedback']) ||
    !isset($_POST['bad_feedback'])
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

$reviewer_name = $_POST['reviewer_name'];
$experience_rating = $_POST['experience_rating'];
$good_feedback = $_POST['good_feedback'];
$bad_feedback = $_POST['bad_feedback'];

$conn = oci_connect("seminar_user", "seminar123", "//localhost:1521/FREEPDB1");

if (!$conn) {
    http_response_code(500);
    $m = oci_error();
    echo json_encode(['success' => false, 'message' => "Connection failed: " . $m['message']]);
    exit;
}

$sql = "INSERT INTO reviews (reviewer_name, experience_rating, good_feedback, bad_feedback) 
        VALUES (:rname, :rate, :good, :bad)";

$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ":rname", $reviewer_name);
oci_bind_by_name($stmt, ":rate", $experience_rating);
oci_bind_by_name($stmt, ":good", $good_feedback);
oci_bind_by_name($stmt, ":bad", $bad_feedback);

$result = oci_execute($stmt);

if ($result) {
    echo json_encode(['success' => true, 'message' => 'Thank you for your feedback!']);
} else {
    http_response_code(500);
    $e = oci_error($stmt);
    echo json_encode(['success' => false, 'message' => "Insert failed: " . $e['message']]);
}

oci_close($conn);
?>
