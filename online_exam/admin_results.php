<?php
include('config.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$exams = mysqli_query($conn, "SELECT exam_id, exam_name FROM exams");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Student Results</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            margin: 0;
            padding: 40px;
        }
        .container {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        form {
            text-align: center;
            margin-bottom: 25px;
        }
        select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            margin-right: 10px;
        }
        button, .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            cursor: pointer;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: center;
        }
        th {
            background: #2575fc;
            color: white;
        }
        tr:nth-child(even) { background: #f9f9f9; }
        .download-btn {
            margin-top: 15px;
            display: inline-block;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>View Student Results</h2>

    <form method="GET">
        <select name="exam_id" required>
            <option value="">Select Exam</option>
            <?php while($e = mysqli_fetch_assoc($exams)) { ?>
                <option value="<?php echo $e['exam_id']; ?>" 
                    <?php if(isset($_GET['exam_id']) && $_GET['exam_id'] == $e['exam_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($e['exam_name']); ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit">View Results</button>
    </form>

    <?php
    if (isset($_GET['exam_id'])) {
        $exam_id = $_GET['exam_id'];

        // Fetch results safely
        $result_query = mysqli_query($conn, "
            SELECT r.result_id, u.username, e.exam_name, r.score, r.total, r.date
            FROM results r
            JOIN users u ON r.user_id = u.id
            JOIN exams e ON r.exam_id = e.exam_id
            WHERE r.exam_id = '$exam_id'
            ORDER BY r.result_id DESC
        ");

        // Check for SQL errors
        if (!$result_query) {
            echo "<p style='color:red; text-align:center;'>SQL Error: " . mysqli_error($conn) . "</p>";
        } elseif (mysqli_num_rows($result_query) == 0) {
            echo "<p style='text-align:center;'>No results found for this exam.</p>";
        } else {
            echo "<table>
                    <tr>
                        <th>Student Username</th>
                        <th>Exam Name</th>
                        <th>Score</th>
                        <th>Total</th>
                        <th>Percentage</th>
                        <th>Date</th>
                    </tr>";
            while ($row = mysqli_fetch_assoc($result_query)) {
                $percentage = ($row['total'] > 0) 
                    ? round(($row['score'] / $row['total']) * 100, 2)
                    : 0;
                echo "<tr>
                        <td>{$row['username']}</td>
                        <td>{$row['exam_name']}</td>
                        <td>{$row['score']}</td>
                        <td>{$row['total']}</td>
                        <td>{$percentage}%</td>
                        <td>{$row['date']}</td>
                      </tr>";
            }
            echo "</table>";

            // CSV Download button
            echo "<form method='POST' action='download_results.php' class='download-btn'>
                    <input type='hidden' name='exam_id' value='$exam_id'>
                    <button type='submit'>Download CSV</button>
                  </form>";
        }
    }
    ?>
</div>
</body>
</html>
