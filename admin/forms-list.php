<?php
require_once(__DIR__ . '/../config/db.php');

$q = $conn->query("
SELECT forms.*, COUNT(form_submissions.id) as total
FROM forms
LEFT JOIN form_submissions ON forms.id = form_submissions.form_id
GROUP BY forms.id
ORDER BY forms.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Forms Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h2>Forms Dashboard</h2>

<?php while($f = $q->fetch_assoc()): ?>

<div class="field">

<h3><?php echo $f['title']; ?></h3>

<p><?php echo $f['description']; ?></p>

<b>Total Submissions:</b> <?php echo $f['total']; ?>

<br><br>

<a href="submissions.php?form_id=<?php echo $f['id']; ?>">
<button>View Submissions</button>
</a>

<a href="edit-form.php?id=<?php echo $f['id']; ?>">
<button>Edit Form</button>
</a>


<a href="../public/form.php?id=<?php echo $f['id']; ?>&preview=1">
<button>Preview</button>
</a>
<br><br>

<input type="text"
value="http://localhost/form-builder/public/form.php?id=<?php echo $f['id']; ?>"
id="live<?php echo $f['id']; ?>"
style="width:80%;padding:5px;" readonly>

<button onclick="copyLink(<?php echo $f['id']; ?>)">Copy Live Link</button>

</div>

<?php endwhile; ?>

</div>

</body>
<script>
function copyLink(id){
    let input = document.getElementById("live"+id);
    input.select();
    document.execCommand("copy");
    alert("Live form link copied!");
}
</script>
</html>