<?php
include "config.php";

$patient_id = $_GET['patient_id'];

$sql = "SELECT r.record_id, r.diagnosis, r.prescription, r.file_path, r.record_hash, r.created_at, u.full_name AS doctor
        FROM medical_records r
        JOIN users u ON r.doctor_id = u.user_id
        WHERE r.patient_id=? ORDER BY r.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

$records = [];
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}

echo json_encode($records);
?>
