<?php
session_start();

$time_duration = 300;

if (!isset($_SESSION['user'])) {
    header("location: log.php");
    exit;
}

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $time_duration)) {
    session_unset();
    session_destroy();
    header("location: log.php?timeout=1");
    exit;
}

$_SESSION['LAST_ACTIVITY'] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    
</head>
<body>
    <div class="dashboard-container">
        <h1>Welcome, <?= $_SESSION['user'] ?></h1>

        <?php if (isset($_COOKIE['user_email'])): ?>
            <div class="info-box">
                Signed in With: <strong><?= $_COOKIE['user_email'] ?></strong>
            </div>
        <?php endif; ?>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>