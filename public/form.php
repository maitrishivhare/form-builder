<?php
require_once(__DIR__ . '/../config/db.php');

$isPreview = isset($_GET['preview']);
$form_id = $_GET['id'] ?? 1;

$res = $conn->query("SELECT * FROM forms WHERE id=$form_id");
$form = $res->fetch_assoc();

$fields = json_decode($form['structure_json'], true);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $form['title']; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">
<?php if($isPreview): ?>
<div style="background:#fff3cd;padding:10px;border:1px solid #ffeeba;margin-bottom:15px;text-align:center;">
    <b>Preview Mode:</b> This form is not live. Submissions are disabled.
</div>
<?php endif; ?>

<h2><?php echo $form['title']; ?></h2>
<p><?php echo $form['description']; ?></p>

<form method="post" action="submit.php<?php if($isPreview)echo '?preview=1'; ?>">

<?php foreach($fields as $i=>$f): ?>

    <label><?php echo $f['label']; ?></label>

    <?php if($f['type']=="text" || $f['type']=="number"): ?>

        <input type="<?php echo $f['type']; ?>" name="field<?php echo $i; ?>" <?php if($f['required']) echo "required"; ?>>

    <?php elseif($f['type']=="dropdown"): ?>

        <select name="field<?php echo $i; ?>" <?php if($f['required']) echo "required"; ?>>
            <?php foreach($f['options'] as $opt): ?>
                <option><?php echo trim($opt); ?></option>
            <?php endforeach; ?>
        </select>

    <?php elseif($f['type']=="checkbox"): ?>

        <?php foreach($f['options'] as $opt): ?>
            <label>
                <input type="checkbox" name="field<?php echo $i; ?>[]" value="<?php echo trim($opt); ?>">
                <?php echo trim($opt); ?>
            </label>
        <?php endforeach; ?>

    <?php endif; ?>

    <br><br>

<?php endforeach; ?>

<input type="hidden" name="form_id" value="<?php echo $form_id; ?>">

<?php if($isPreview): ?>
    <button type="button" disabled style="background:#999;cursor:not-allowed;">
        Preview Mode (Submission Disabled)
    </button>
<?php else: ?>
    <button type="submit">Submit</button>
<?php endif; ?>
</form>

</div>

</body>
</html>