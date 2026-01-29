<?php
require_once(__DIR__ . '/../config/db.php');

$form_id = $_GET['form_id'];

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="submissions.csv"');

$output = fopen("php://output", "w");

// CSV Header
fputcsv($output, ['Submission ID', 'Submitted At', 'Responses']);

$stmt = $conn->prepare("SELECT id, response_json, submitted_at FROM form_submissions WHERE form_id=?");
$stmt->bind_param("i", $form_id);
$stmt->execute();
$res = $stmt->get_result();

while($row = $res->fetch_assoc()){
    fputcsv($output, [
        $row['id'],
        $row['submitted_at'],
        $row['response_json']
    ]);
}

fclose($output);
exit;
?>