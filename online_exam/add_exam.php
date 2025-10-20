<?php
include('config.php');
session_start();

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $exam_name = mysqli_real_escape_string($conn, $_POST['exam_name']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $total_marks = mysqli_real_escape_string($conn, $_POST['total_marks']);
    $marks_per_question = mysqli_real_escape_string($conn, $_POST['marks_per_question']);
    $instructions = mysqli_real_escape_string($conn, $_POST['instructions']);

    // Insert into exams table
    $query = "INSERT INTO exams (exam_name, duration, total_marks, marks_per_question, instructions) 
              VALUES ('$exam_name', '$duration', '$total_marks', '$marks_per_question', '$instructions')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('✅ Exam created successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Error creating exam. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Exam - Admin</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            width: 430px;
            padding: 35px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            outline: none;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input:focus,
        textarea:focus {
            border-color: #2575fc;
            box-shadow: 0 0 6px rgba(37, 117, 252, 0.3);
        }

        textarea {
            resize: none;
            height: 100px;
        }

        button {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
            width: 100%;
        }

        button:hover {
            background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
            transform: scale(1.05);
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #333;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #2575fc;
        }

        label {
            text-align: left;
            display: block;
            font-weight: 500;
            color: #444;
            margin-top: 10px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Create New Exam</h2>
        <form method="POST">
            <label>Exam Name</label>
            <input type="text" name="exam_name" placeholder="e.g. Physics Test" required>

            <label>Duration (minutes)</label>
            <input type="number" name="duration" placeholder="e.g. 30" required>

            <label>Total Marks</label>
            <input type="number" name="total_marks" placeholder="e.g. 100" required>

            <label>Marks per Question</label>
            <input type="number" name="marks_per_question" placeholder="e.g. 2" required>

            <label>Instructions</label>
            <textarea name="instructions" placeholder="Enter exam instructions here..." required></textarea>

            <button type="submit">Create Exam</button>
        </form>
        <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html>




