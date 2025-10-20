<?php
include('config.php');
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$exams = mysqli_query($conn, "SELECT * FROM exams");
?>
<!DOCTYPE html>
<html>
<head>
<title>Available Exams | Online Exam Portal</title>
<link rel="stylesheet" href="css/style.css">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #89f7fe, #66a6ff);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.container {
  text-align: center;
  width: 90%;
  max-width: 1000px;
}

h2 {
  font-size: 30px;
  color: #333;
  margin-bottom: 40px;
  background: #fff;
  display: inline-block;
  padding: 15px 40px;
  border-radius: 15px;
  box-shadow: 0 4px 18px rgba(0,0,0,0.15);
}

/* Exam Cards Layout */
.exam-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
}

.exam-card {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
  padding: 30px 25px;
  width: 280px;
  transition: all 0.3s ease;
  text-align: center;
}

.exam-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
}

.exam-card h3 {
  font-size: 22px;
  color: #222;
  margin-bottom: 10px;
}

.exam-card p {
  font-size: 15px;
  color: #555;
  margin-bottom: 8px;
}

.exam-card .btn {
  background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
  color: #fff;
  text-decoration: none;
  padding: 10px 25px;
  border-radius: 8px;
  font-weight: 500;
  display: inline-block;
  transition: all 0.3s ease;
}

.exam-card .btn:hover {
  background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
  transform: scale(1.05);
}

/* Logout Button */
.logout-btn {
  margin-top: 40px;
  display: inline-block;
  background: #ff4b5c;
  color: white;
  text-decoration: none;
  padding: 10px 25px;
  border-radius: 8px;
  font-weight: 600;
  transition: background 0.3s ease;
}

.logout-btn:hover {
  background: #d42e3d;
}
</style>
</head>
<body>
<div class="container">
  <h2>Available Exams</h2>

  <div class="exam-grid">
    <?php while($e = mysqli_fetch_assoc($exams)) { ?>
      <div class="exam-card">
        <h3><?php echo ucfirst($e['exam_name']); ?></h3>
        <p>⏱ Duration: <?php echo $e['duration']; ?> minutes</p>
        <?php if(isset($e['total_marks'])) { ?>
          <p>📘 Total Marks: <?php echo $e['total_marks']; ?></p>
        <?php } ?>
        <?php if(isset($e['marks_per_question'])) { ?>
          <p>⚡ Marks per Question: <?php echo $e['marks_per_question']; ?></p>
        <?php } ?>
        <a class="btn" href="instructions.php?exam_id=<?php echo $e['exam_id']; ?>">Start</a>
      </div>
    <?php } ?>
  </div>

  <a href="logout.php" class="logout-btn">Logout</a>
</div>
</body>
</html>






