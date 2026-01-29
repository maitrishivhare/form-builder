<?php
require_once(__DIR__ . '/../config/db.php');

$form_id = $_GET['form_id'] ?? 0;
// Pagination settings
$limit = 5; // submissions per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

// Fetch form
$form = $conn->query("SELECT * FROM forms WHERE id=$form_id")->fetch_assoc();

// Total submissions
$total = $conn->query("SELECT COUNT(*) c FROM form_submissions WHERE form_id=$form_id")
              ->fetch_assoc()['c'];

// Fetch submissions
$q = $conn->query("SELECT * FROM form_submissions WHERE form_id=$form_id ORDER BY submitted_at DESC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html>
<head>
<title>Submissions</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h2><?php echo htmlspecialchars($form['title']); ?> — Submissions</h2>

<a href="export.php?form_id=<?php echo $form_id; ?>">
<button>⬇ Export CSV</button>
</a>

<p><b>Total Submissions:</b> <?php echo $total; ?></p>

<a href="forms-list.php">
<button>← Back</button>
</a>

<?php
// ---------- BASIC ANALYTICS ----------
$analytics = [];

$res = $conn->query("SELECT response_json FROM form_submissions WHERE form_id=$form_id");

while($r = $res->fetch_assoc()){
    $resp = json_decode($r['response_json'], true);
    if(!$resp) continue;

    foreach($resp as $label=>$value){
        if(is_array($value)){
            foreach($value as $v){
                $analytics[$label][$v] = ($analytics[$label][$v] ?? 0) + 1;
            }
        } else {
            $analytics[$label][$value] = ($analytics[$label][$value] ?? 0) + 1;
        }
    }
}
?>

<h3>Analytics</h3>

<?php foreach($analytics as $field=>$opts): ?>

<b><?php echo htmlspecialchars($field); ?></b>
<ul>
<?php
$max = 0;
$top = '';
foreach($opts as $k=>$c){
    if($c > $max){ $max = $c; $top = $k; }
?>
<li><?php echo htmlspecialchars($k); ?> — <?php echo $c; ?></li>
<?php } ?>
</ul>

<b>Most selected:</b> <?php echo htmlspecialchars($top); ?>

<hr>

<?php endforeach; ?>
<hr>

<h3>Submissions</h3>

<?php while($row = $q->fetch_assoc()): ?>
<?php $data = json_decode($row['response_json'], true); ?>

<div class="field">

<b>ID:</b> <?php echo $row['id']; ?><br>
<b>Date:</b> <?php echo $row['submitted_at']; ?><br>

<hr>

<?php foreach($data as $k=>$v): ?>
<b><?php echo htmlspecialchars($k); ?>:</b>
<?php echo is_array($v) ? implode(", ", $v) : htmlspecialchars($v); ?>
<br>
<?php endforeach; ?>

</div>

<?php endwhile; ?>

<?php
// Total records for pagination
$totalRows = $conn->query("SELECT COUNT(*) c FROM form_submissions WHERE form_id=$form_id")->fetch_assoc()['c'];
$totalPages = ceil($totalRows / $limit);
?>

<div style="text-align:center;margin-top:20px;">

<?php if($page > 1): ?>
<a href="?form_id=<?php echo $form_id; ?>&page=<?php echo $page-1; ?>">
<button>← Prev</button>
</a>
<?php endif; ?>

Page <?php echo $page; ?> of <?php echo $totalPages; ?>

<?php if($page < $totalPages): ?>
<a href="?form_id=<?php echo $form_id; ?>&page=<?php echo $page+1; ?>">
<button>Next →</button>
</a>
<?php endif; ?>

</div>
</div>

</body>
</html>