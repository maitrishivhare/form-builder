<?php
require_once(__DIR__ . '/../config/db.php');

if(isset($_POST['save'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];
    $json = $_POST['structure_json'];

    $stmt = $conn->prepare("INSERT INTO forms (title, description, structure_json) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $desc, $json);
    $stmt->execute();

    echo "<script>alert('Form Saved Successfully');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Form</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <h2>Create New Form</h2>

    <form id="formBuilder" method="post">

    <input type="text" name="title" placeholder="Form Title" required>

    <textarea name="description" placeholder="Form Description"></textarea>

    <div id="fields"></div>

    <input type="hidden" name="structure_json" id="structure_json">

    <button type="button" onclick="addField()">+ Add Field</button>

    <br><br>

    <button type="submit" name="save">Save Form</button>

    </form>

</div>

<script src="../assets/js/script.js"></script>

</body>
</html>