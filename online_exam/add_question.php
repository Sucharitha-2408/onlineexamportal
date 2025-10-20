<?php
include('config.php'); 
session_start();
$exams = mysqli_query($conn, "SELECT * FROM exams");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $exam = $_POST['exam_id'];
    $q = $_POST['question'];
    $o1 = $_POST['opt1'];
    $o2 = $_POST['opt2'];
    $o3 = $_POST['opt3'];
    $o4 = $_POST['opt4'];
    $c = $_POST['correct'];

    mysqli_query($conn, "INSERT INTO questions (exam_id, question_text, option1, option2, option3, option4, correct_answer)
                         VALUES ('$exam','$q','$o1','$o2','$o3','$o4','$c')");
    echo "<script>alert('Question Added Successfully!');window.location='add_question.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Question | Admin Panel</title>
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
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.5s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #222;
            font-weight: 600;
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        select, input[type="text"], textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d0d7ff;
            border-radius: 10px;
            font-size: 15px;
            transition: 0.2s;
            outline: none;
        }

        select:focus, input[type="text"]:focus, textarea:focus {
            border-color: #2575fc;
            box-shadow: 0 0 8px rgba(37,117,252,0.3);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .btn {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            border: none;
            padding: 14px 0;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, #2575fc, #6a11cb);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Question</h2>
        <form method="POST">
            <select name="exam_id" required>
                <option value="">Select Exam</option>
                <?php while($e = mysqli_fetch_assoc($exams)) { 
                    echo "<option value='{$e['exam_id']}'>{$e['exam_name']}</option>";
                } ?>
            </select>

            <textarea name="question" placeholder="Enter question text here..." required></textarea>
            <input type="text" name="opt1" placeholder="Option 1" required>
            <input type="text" name="opt2" placeholder="Option 2" required>
            <input type="text" name="opt3" placeholder="Option 3" required>
            <input type="text" name="opt4" placeholder="Option 4" required>
            <input type="text" name="correct" placeholder="Enter Correct Option (text)" required>

            <button type="submit" class="btn">Add Question</button>
        </form>
        <footer>© 2025 Online Exam Portal | Admin Dashboard</footer>
    </div>
</body>
</html>

