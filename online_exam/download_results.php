<?php
include('config.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['exam_id'])) {
    $exam_id = $_POST['exam_id'];

    $result = mysqli_query($conn, "
        SELECT u.username, e.exam_name, r.score, r.total, r.date
        FROM results r
        JOIN users u ON r.user_id = u.id
        JOIN exams e ON r.exam_id = e.exam_id
        WHERE r.exam_id = '$exam_id'
    ");

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=exam_results.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Username', 'Exam Name', 'Score', 'Total', 'Percentage', 'Date']);

    while ($row = mysqli_fetch_assoc($result)) {
        $percentage = round(($row['score'] / $row['total']) * 100, 2);
        fputcsv($output, [$row['username'], $row['exam_name'], $row['score'], $row['total'], $percentage . '%', $row['date']]);
    }
    fclose($output);
    exit();
}
?>
