<?php
require 'session.php';
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT email FROM users WHERE id = :id"
);
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Dashboard</h1>

<p>Logged in as:
    <?= htmlspecialchars($user['email']) ?>
</p>

<form method="POST">
    <button type="submit" name="logout">Logout</button>
</form>

</body>
</html>
