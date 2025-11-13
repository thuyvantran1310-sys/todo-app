<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Công Việc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">To-Do List</a>
            <div class="navbar-nav ms-auto">
                <?php if (is_logged_in()): ?>
                    <span class="navbar-text me-3">Xin chào, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="logout.php" class="btn btn-outline-light">Đăng xuất</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light">Đăng nhập</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container mt-4">