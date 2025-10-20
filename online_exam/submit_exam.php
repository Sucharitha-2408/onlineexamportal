<?php
include('config.php');
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$exam_id = $_POST['exam_id'];

// Fetch all questions of that exam
$questions = mysqli_query($conn, "SELECT q_id, correct_answer FROM questions WHERE exam_id='$exam_id'");

$total = mysqli_num_rows($questions);
$score = 0;

// Evaluate answers
if(isset($_POST['answers'])){
    foreach($questions as $q){
        $qid = $q['q_id'];
        $correct = trim(strtolower($q['correct_answer']));
        
        if(isset($_POST['answers'][$qid])){
            $user_ans = trim(strtolower($_POST['answers'][$qid]));
            if($user_ans == $correct){
                $score++;
            }
        }
    }
}

// Insert into results table
mysqli_query($conn, "INSERT INTO results (user_id, exam_id, score, total) VALUES ('$user_id', '$exam_id', '$score', '$total')");

// Redirect to result page
header("Location: result.php?exam_id=$exam_id");
exit();
?>


