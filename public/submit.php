<?php
require_once(__DIR__ . '/../config/db.php');

$form_id = $_POST['form_id'];

// Fetch form structure
$res = $conn->query("SELECT structure_json FROM forms WHERE id=$form_id");
$form = $res->fetch_assoc();
$fields = json_decode($form['structure_json'], true);

$errors = [];
$response = [];

// Validate each field
foreach($fields as $i => $f){

    $key = "field".$i;
    $value = $_POST[$key] ?? "";

    // Required validation
    if($f['required'] && empty($value)){
        $errors[] = $f['label']." is required";
        continue;
    }

    // Number validation
    if($f['type']=="number" && !empty($value) && !is_numeric($value)){
        $errors[] = $f['label']." must be numeric";
        continue;
    }

    $response[$f['label']] = $value;
}

// If validation failed
if(count($errors) > 0){
    echo "<h3>Form Errors:</h3>";
    foreach($errors as $e){
        echo $e."<br>";
    }
    echo "<br><a href='javascript:history.back()'>Go Back</a>";
    exit;
}

// Save submission
$json = json_encode($response);

$stmt = $conn->prepare("INSERT INTO form_submissions (form_id, response_json) VALUES (?, ?)");
$stmt->bind_param("is", $form_id, $json);
$stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Thank You</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container" style="text-align:center">

<h2>Thank you!</h2>
<p>Your response has been submitted successfully.</p>

</div>

</body>
</html>