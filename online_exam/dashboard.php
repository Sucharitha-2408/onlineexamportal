<?php
require 'config.php';
require_login();


// fetch exams
$res = $mysqli->query('SELECT id, name, duration_minutes FROM exams');
$exams = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
<div class="header">
<h1>Welcome, <?=htmlspecialchars($_SESSION['username'])?></h1>
<div>
<a href="logout.php"><button class="secondary">Logout</button></a>
</div>
</div>
<h3 class="small">Available Exams</h3>
<?php if(empty($exams)):?>
<p>No exams available.</p>
<?php else: ?>
<ul>
<?php foreach($exams as $e):?>
<li style="margin-bottom:8px">
<strong><?=htmlspecialchars($e['name'])?></strong> — Duration: <?=$e['duration_minutes']?> mins
<a href="exam.php?exam_id=<?=$e['id']?>"><button style="margin-left:10px">Start</button></a>
</li>
<?php endforeach;?>
</ul>
<?php endif;?>
<hr>
<p><a href="result.php">See past results</a> (if any)</p>
</div>
</body>
</html>