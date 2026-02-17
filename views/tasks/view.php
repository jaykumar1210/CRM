<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Task.php';
requireLogin();
$id=(int)($_GET['id']??0); if(!$id) redirect(BASE_URL.'/views/tasks/list.php','Invalid ID','error');
$model=new Task(); $record=$model->getById($id);
if(!$record) redirect(BASE_URL.'/views/tasks/list.php','Task not found','error');
$pageTitle=$record['title']; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header flex-between">
    <div><h2><?php echo htmlspecialchars($record['title']); ?></h2><p><?php echo getPriorityBadge($record['priority']); ?> <?php echo getStatusBadge($record['status']); ?></p></div>
    <div class="flex gap-2">
        <?php if(hasPermission('edit_tasks')): ?><a href="<?php echo BASE_URL; ?>/views/tasks/edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit</a><?php endif; ?>
        <a href="<?php echo BASE_URL; ?>/views/tasks/list.php" class="btn btn-outline">← Back</a>
    </div>
</div>
<div class="detail-grid">
    <div class="detail-main"><div class="card"><div class="card-header"><h3>Task Details</h3></div><div class="card-body">
        <div class="info-grid">
            <div class="info-item"><label>Status</label><p><?php echo getStatusBadge($record['status']); ?></p></div>
            <div class="info-item"><label>Priority</label><p><?php echo getPriorityBadge($record['priority']); ?></p></div>
            <div class="info-item"><label>Due Date</label><p><?php echo $record['due_date']?formatDateTime($record['due_date']):'-'; ?></p></div>
            <div class="info-item"><label>Assigned To</label><p><?php echo htmlspecialchars($record['assigned_first_name'].' '.$record['assigned_last_name']); ?></p></div>
            <div class="info-item"><label>Created By</label><p><?php echo htmlspecialchars($record['creator_first_name'].' '.$record['creator_last_name']); ?></p></div>
            <?php if($record['completed_at']): ?><div class="info-item"><label>Completed</label><p><?php echo formatDateTime($record['completed_at']); ?></p></div><?php endif; ?>
        </div>
        <?php if($record['description']): ?><hr class="divider"><label class="info-label">Description</label><p><?php echo nl2br(htmlspecialchars($record['description'])); ?></p><?php endif; ?>
    </div></div></div>
    <div class="detail-sidebar"><div class="card"><div class="card-header"><h3>Record Info</h3></div><div class="card-body">
        <div class="info-item"><label>Created</label><p><?php echo formatDateTime($record['created_at']); ?></p></div>
        <div class="info-item"><label>Updated</label><p><?php echo formatDateTime($record['updated_at']); ?></p></div>
    </div></div></div>
</div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
