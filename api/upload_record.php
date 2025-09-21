<?php
include "config.php";

$patient_id = $_POST['patient_id'];
$doctor_id = $_POST['doctor_id'];
$diagnosis = $_POST['diagnosis'];
$prescription = $_POST['prescription'];

$file_path = "";
if (!empty($_FILES['file']['name'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) mkdir($target_dir);
    $file_path = $target_dir . basename($_FILES['file']['name']);
    move_uploaded_file($_FILES['file']['tmp_name'], $file_path);
}

$data = $patient_id . $doctor_id . $diagnosis . $prescription . time();
$record_hash = hash("sha256", $data);

$conn->query("INSERT INTO medical_records (patient_id, doctor_id, diagnosis, prescription, file_path, record_hash) 
              VALUES ('$patient_id', '$doctor_id', '$diagnosis', '$prescription', '$file_path', '$record_hash')");

$last_block = $conn->query("SELECT record_hash FROM blockchain ORDER BY block_id DESC LIMIT 1")->fetch_assoc();
$prev_hash = $last_block ? $last_block['record_hash'] : NULL;

$conn->query("INSERT INTO blockchain (record_hash, prev_hash) VALUES ('$record_hash', '$prev_hash')");

echo json_encode(["status" => "success", "hash" => $record_hash]);
?>