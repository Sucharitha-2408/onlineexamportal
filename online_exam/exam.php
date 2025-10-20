<?php
include('config.php'); 
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username']; // assuming username stored in session

// Get exam info
$exam_id = $_GET['exam_id'];
$exam_result = mysqli_query($conn, "SELECT * FROM exams WHERE exam_id='$exam_id'");
if(mysqli_num_rows($exam_result) == 0){
    die("Exam not found.");
}
$exam = mysqli_fetch_assoc($exam_result);

// Get questions
$questions = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id='$exam_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($exam['exam_name']); ?> | Online Exam</title>
    <link rel="stylesheet" href="./css/style.css?v=<?php echo time(); ?>">
    <script src="js/timer.js"></script>
</head>
<body onload="startTimer(<?php echo $exam['duration']; ?>)">
    <header>
        <h2><?php echo htmlspecialchars($exam['exam_name']); ?></h2>
        <div>
            <span class="welcome">Welcome, <?php echo htmlspecialchars($username); ?></span> |
            <span>Time Left: <span id="timer"></span></span>
        </div>
    </header>

    <div class="container">
        <h3 class="exam-title">Answer the following questions carefully:</h3>
            <form method="POST" action="submit_exam.php?redirect=result.php">
            <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
            <?php 
            $count = 1;
            while($q = mysqli_fetch_assoc($questions)) { ?>
                <div class="question-card">
                    <p class="question-text"><?php echo $count . ". " . htmlspecialchars($q['question_text']); ?></p>
                    <div class="options">
                        <?php for($i = 1; $i <= 4; $i++) { 
                            $opt = "option".$i; ?>
                            <label class="option-label">
                                <input type="radio" name="answers[<?php echo $q['q_id']; ?>]" value="<?php echo htmlspecialchars($q[$opt]); ?>">
                                <span><?php echo htmlspecialchars($q[$opt]); ?></span>
                            </label>
                        <?php } ?>
                    </div>
                </div>
            <?php 
            $count++;
            } ?>
            <button type="submit" class="btn">Submit Exam</button>
        </form>
    </div>

    <footer>© 2025 Online Exam Portal | All Rights Reserved</footer>
</body>
</html>






