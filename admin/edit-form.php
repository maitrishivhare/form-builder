<?php
require_once(__DIR__ . '/../config/db.php');

$id = $_GET['id'];

$form = $conn->query("SELECT * FROM forms WHERE id=$id")->fetch_assoc();
$fields = json_decode($form['structure_json'], true);

// Save edits
if(isset($_POST['save'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];

    $labels = $_POST['label'];
    $types = $_POST['type'];
    $reqs = $_POST['required'];
    $opts = $_POST['options'];

    $new = [];

    for($i=0;$i<count($labels);$i++){
        if(trim($labels[$i])=="") continue;

        $f = [
            "label"=>$labels[$i],
            "type"=>$types[$i],
            "required"=> isset($reqs[$i]),
        ];

        if($types[$i]=="dropdown" || $types[$i]=="checkbox"){
            $f['options'] = explode(",", $opts[$i]);
        }

        $new[] = $f;
    }

    $json = json_encode($new);

    $stmt = $conn->prepare("UPDATE forms SET title=?, description=?, structure_json=? WHERE id=?");
    $stmt->bind_param("sssi",$title,$desc,$json,$id);
    $stmt->execute();

    header("Location: forms-list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Form</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h2>Edit Form</h2>

<form method="post">

<input name="title" value="<?php echo $form['title']; ?>" required>
<textarea name="description"><?php echo $form['description']; ?></textarea>

<hr>

<?php foreach($fields as $i=>$f): ?>

<div class="field draggable">

<button type="button" onclick="moveUp(this)">⬆</button>
<button type="button" onclick="moveDown(this)">⬇</button>

<input name="label[]" value="<?php echo $f['label']; ?>">

<select name="type[]">
<option <?php if($f['type']=="text") echo "selected"; ?>>text</option>
<option <?php if($f['type']=="number") echo "selected"; ?>>number</option>
<option <?php if($f['type']=="dropdown") echo "selected"; ?>>dropdown</option>
<option <?php if($f['type']=="checkbox") echo "selected"; ?>>checkbox</option>
</select>

<input type="checkbox" name="required[<?php echo $i; ?>]" <?php if($f['required']) echo "checked"; ?>> Required

<input name="options[]" value="<?php echo isset($f['options'])?implode(",",$f['options']):""; ?>" placeholder="options">

</div>

<?php endforeach; ?>

<button type="button" onclick="addField()">+ Add Field</button>

<button name="save">Save Changes</button>

</form>

</div>

<script>
function addField(){

    let div = document.createElement("div");
    div.className="field";

    div.innerHTML = `
    <input name="label[]" placeholder="Label">

    <select name="type[]">
        <option>text</option>
        <option>number</option>
        <option>dropdown</option>
        <option>checkbox</option>
    </select>

    <input type="checkbox" name="required[]"> Required

    <input name="options[]" placeholder="options (a,b,c)">
    `;

    document.querySelector("form").insertBefore(div, document.querySelector("button[name='save']"));
}
</script>
<script>
function moveUp(btn){
    let field = btn.parentElement;
    let prev = field.previousElementSibling;
    if(prev) field.parentNode.insertBefore(field, prev);
}

function moveDown(btn){
    let field = btn.parentElement;
    let next = field.nextElementSibling;
    if(next) field.parentNode.insertBefore(next, field);
}
</script>
</body>
</html>