<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare(
        "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)"
    );
    $stmt->execute([$student_id, $name, $password]);

    header("Location: login.php");
    exit;
}
?>

<form method="POST">
    <input name="student_id" required placeholder="Student ID">
    <input name="name" required placeholder="Name">
    <input name="password" type="password" required placeholder="Password">
    <button type="submit">Register</button>
</form>
