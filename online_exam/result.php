<?php
include('config.php'); 
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$eid = $_GET['exam_id'];

$res = mysqli_query($conn, "SELECT * FROM results WHERE user_id='$uid' AND exam_id='$eid' ORDER BY result_id DESC LIMIT 1");
$r = mysqli_fetch_assoc($res);

$percent = round(($r['score'] / $r['total']) * 100, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Result</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 40px 50px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        h2 {
            color: #222;
            margin-bottom: 15px;
        }

        p {
            font-size: 18px;
            color: #333;
            margin: 8px 0;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, #2575fc, #6a11cb);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🎉 Exam Completed Successfully!</h2>
        <p><b>Score:</b> <?php echo $r['score'] . " / " . $r['total']; ?></p>
        <p><b>Percentage:</b> <?php echo $percent . "%"; ?></p>
        <a href="exam_list.php" class="btn">Back to Exams</a>
    </div>
</body>
</html>

