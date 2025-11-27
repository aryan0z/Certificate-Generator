<?php
$name = $_POST['name'];
$topic = $_POST['topic'];
$date = $_POST['date'];

// Oracle DB Connection
$conn = oci_connect("seminar_user", "seminar123", "//localhost:1521/FREEPDB1");
if (!$conn) {
    die("DB connection failed: " . oci_error()['message']);
}

// Insert data
$sql = "INSERT INTO seminar_attendance (student_name, topic, seminar_date, location, coordinator)
        VALUES (:name, :topic, TO_DATE(:s_date, 'YYYY-MM-DD'), :location, :coordinator)";


$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ':name', $name);
oci_bind_by_name($stid, ':topic', $topic);
oci_bind_by_name($stid, ':s_date', $date);  // ✅ Changed :date → :s_date
oci_bind_by_name($stid, ':location', $_POST['location']);
oci_bind_by_name($stid, ':coordinator', $_POST['coordinator']);


$r = oci_execute($stid);
oci_close($conn);

if ($r) {
   header("Location: generate_certificate.php?" . http_build_query([
    'name' => $name,
    'topic' => $topic,
    'date' => $date,
    'location' => $_POST['location'],
    'coordinator' => $_POST['coordinator']
]));

    exit;
} else {
    echo "Insert failed!";
}
?>
