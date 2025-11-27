<?php
$conn = oci_connect("system", "Admin@123", "//localhost:1521/FREE");

if (!$conn) {
    $e = oci_error();
    die("Oracle connection failed: " . $e['message']);
}

echo "Connected to Oracle successfully!";
oci_close($conn);
?>