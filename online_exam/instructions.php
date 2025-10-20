<?php
include('config.php');
session_start();

// Check if student is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['exam_id'])){
    header("Location: exam_list.php");
    exit();
}

$exam_id = $_GET['exam_id'];
$exam = mysqli_query($conn, "SELECT * FROM exams WHERE exam_id='$exam_id'");
if(mysqli_num_rows($exam) == 0){
    echo "<h3>Invalid Exam ID!</h3>";
    exit();
}
$e = mysqli_fetch_assoc($exam);
?>
<!DOCTYPE html>
<html>
<head>
<title>Exam Instructions | <?php echo $e['exam_name']; ?></title>
<link rel="stylesheet" href="css/style.css">
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #74ebd5, #ACB6E5);
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}

.container {
  background: #fff;
  padding: 40px 50px;
  border-radius: 16px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  width: 80%;
  max-width: 800px;
}

h2 {
  text-align: center;
  color: #333;
  margin-bottom: 25px;
  font-size: 26px;
}

.exam-info {
  background: #f4f7ff;
  padding: 15px 25px;
  border-left: 5px solid #2575fc;
  border-radius: 8px;
  margin-bottom: 20px;
}

.exam-info p {
  margin: 5px 0;
  font-size: 16px;
  color: #444;
}

.instructions {
  text-align: left;
  margin-bottom: 25px;
  font-size: 15px;
  color: #333;
  line-height: 1.6;
}

.instructions ul {
  list-style-type: disc;
  padding-left: 20px;
}

.checkbox-container {
  text-align: center;
  margin-top: 20px;
  margin-bottom: 20px;
}

button {
  background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
  color: white;
  border: none;
  padding: 12px 30px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  font-weight: bold;
  transition: 0.3s;
}

button:disabled {
  background: #ccc;
  cursor: not-allowed;
}

button:hover:enabled {
  transform: scale(1.05);
}
</style>
</head>
<body>
<div class="container">
  <h2>Exam Instructions</h2>

  <div class="exam-info">
    <p><strong>Exam Name:</strong> <?php echo ucfirst($e['exam_name']); ?></p>
    <p><strong>Duration:</strong> <?php echo $e['duration']; ?> minutes</p>
    <p><strong>Total Marks:</strong> <?php echo isset($e['total_marks']) ? $e['total_marks'] : 'Not Specified'; ?></p>
    <p><strong>Marks per Question:</strong> <?php echo isset($e['marks_per_question']) ? $e['marks_per_question'] : 'Not Specified'; ?></p>
  </div>

  <div class="instructions">
    <h3>General Instructions:</h3>
    <ul>
      <li>Read each question carefully before answering.</li>
      <li>Once the exam begins, the timer will start immediately.</li>
      <li>You must submit the test before the timer ends.</li>
      <li>Do not refresh or close the browser during the exam.</li>
      <li>Each question carries equal marks unless specified otherwise.</li>
      <li>No negative marking unless mentioned.</li>
      <li>Make sure you have a stable internet connection.</li>
      <li>Use only one device to attend the test.</li>
      <li>Switching tabs or windows may lead to disqualification.</li>
      <li>All answers must be submitted before clicking the “Finish” button.</li>
      <li>Your answers are automatically saved after each question.</li>
      <li>Once submitted, answers cannot be changed.</li>
      <li>Cheating or malpractice will lead to cancellation of results.</li>
      <li>Use the navigation panel to move between questions.</li>
      <li>After the exam ends, you can view your score on the results page.</li>
    </ul>
  </div>

  <div class="checkbox-container">
    <label>
      <input type="checkbox" id="agreeCheckbox"> I have read and understood all the instructions.
    </label>
  </div>

  <div style="text-align:center;">
    <button id="startBtn" disabled onclick="startExam()">Start Exam</button>
  </div>
</div>

<script>
const checkbox = document.getElementById('agreeCheckbox');
const startBtn = document.getElementById('startBtn');

checkbox.addEventListener('change', () => {
  startBtn.disabled = !checkbox.checked;
});

function startExam() {
  window.location.href = "exam.php?exam_id=<?php echo $exam_id; ?>";
}
</script>
</body>
</html>



