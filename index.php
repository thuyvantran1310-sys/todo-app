<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];

// Lọc và sắp xếp
$status_filter = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'due_date';

$allowed_sorts = ['due_date', 'created_at', 'title'];
$sort = in_array($sort, $allowed_sorts) ? $sort : 'due_date';

$sql = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$user_id];

if ($status_filter && in_array($status_filter, ['pending', 'in_progress', 'completed'])) {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
}

$sql .= " ORDER BY $sort ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Danh sách công việc</h2>
    <a href="add_task.php" class="btn btn-success">+ Thêm công việc</a>
</div>

<!-- Bộ lọc -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" <?= $status_filter=='pending'?'selected':'' ?>>Chưa làm</option>
                    <option value="in_progress" <?= $status_filter=='in_progress'?'selected':'' ?>>Đang làm</option>
                    <option value="completed" <?= $status_filter=='completed'?'selected':'' ?>>Hoàn thành</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="sort" class="form-select">
                    <option value="due_date" <?= $sort=='due_date'?'selected':'' ?>>Sắp xếp theo hạn</option>
                    <option value="created_at" <?= $sort=='created_at'?'selected':'' ?>>Ngày tạo</option>
                    <option value="title" <?= $sort=='title'?'selected':'' ?>>Tên công việc</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Lọc</button>
            </div>
        </form>
    </div>
</div>

<!-- Danh sách -->
<div class="row">
    <?php if (empty($tasks)): ?>
        <div class="col-12">
            <div class="alert alert-info text-center">Chưa có công việc nào.</div>
        </div>
    <?php else: ?>
        <?php foreach ($tasks as $task): ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($task['title']) ?></h5>
                        <?php if ($task['description']): ?>
                            <p class="card-text text-muted"><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                        <?php endif; ?>
                        <p>
                            <strong>Hạn:</strong> <?= $task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : 'Không có' ?><br>
                            <strong>Trạng thái:</strong>
                            <span class="badge bg-<?= $task['status']=='completed'?'success':($task['status']=='in_progress'?'warning':'secondary') ?>">
                                <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                            </span>
                        </p>
                        <div class="btn-group">
                            <a href="edit_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-primary">Sửa</a>
                            <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa công việc này?')">Xóa</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>