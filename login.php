<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT password FROM students WHERE student_id = ?");
    $stmt->execute([$student_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    }

    echo "Invalid credentials";
}
?>

<form method="POST">
    <input name="student_id" required placeholder="Student ID">
    <input name="password" type="password" required placeholder="Password">
    <button type="submit">Login</button>
</form>
