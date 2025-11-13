<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, due_date = ?, status = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$title, $description, $due_date ?: null, $status, $id, $_SESSION['user_id']]);
    header('Location: index.php');
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<h2>Chỉnh sửa công việc</h2>
<form method="POST">
    <div class="mb-3">
        <label class="form-label">Tiêu đề</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($task['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($task['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Ngày hết hạn</label>
        <input type="date" name="due_date" class="form-control" value="<?= $task['due_date'] ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Chưa làm</option>
            <option value="in_progress" <?= $task['status']=='in_progress'?'selected':'' ?>>Đang làm</option>
            <option value="completed" <?= $task['status']=='completed'?'selected':'' ?>>Hoàn thành</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="index.php" class="btn btn-secondary">Hủy</a>
</form>

<?php include 'includes/footer.php'; ?>