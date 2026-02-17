<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Task.php';
requireLogin();
$model=new Task();
$filters=['status'=>$_GET['status']??'','priority'=>$_GET['priority']??'','search'=>$_GET['search']??''];
$records=$model->getAll($filters);
$pageTitle='Tasks'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header flex-between">
    <div><h2>Tasks</h2><p><?php echo count($records); ?> tasks</p></div>
    <?php if(hasPermission('create_tasks')): ?><a href="<?php echo BASE_URL; ?>/views/tasks/create.php" class="btn btn-primary">+ New Task</a><?php endif; ?>
</div>
<div class="card"><div class="card-body">
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="form-control" placeholder="Search tasks..." value="<?php echo htmlspecialchars($filters['search']); ?>" style="max-width:220px">
        <select name="status" class="form-control" style="max-width:150px"><option value="">All Status</option>
            <?php foreach(['pending','in_progress','completed','cancelled'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $filters['status']==$s?'selected':''; ?>><?php echo ucwords(str_replace('_',' ',$s)); ?></option><?php endforeach; ?>
        </select>
        <select name="priority" class="form-control" style="max-width:130px"><option value="">All Priority</option>
            <?php foreach(['low','medium','high','urgent'] as $p): ?><option value="<?php echo $p; ?>" <?php echo $filters['priority']==$p?'selected':''; ?>><?php echo ucfirst($p); ?></option><?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        <?php if($filters['search']||$filters['status']||$filters['priority']): ?><a href="?" class="btn btn-outline">Clear</a><?php endif; ?>
    </form>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Title</th><th>Priority</th><th>Status</th><th>Due Date</th><th>Assigned To</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($records)): ?><tr><td colspan="6" class="text-center"><p class="empty-state">No tasks found</p></td></tr>
        <?php else: foreach($records as $r): ?>
            <tr>
                <td><a href="<?php echo BASE_URL; ?>/views/tasks/view.php?id=<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['title']); ?></a></td>
                <td><?php echo getPriorityBadge($r['priority']); ?></td>
                <td><?php echo getStatusBadge($r['status']); ?></td>
                <td><?php echo $r['due_date'] ? formatDateTime($r['due_date']) : '-'; ?></td>
                <td><?php echo htmlspecialchars($r['assigned_first_name'].' '.$r['assigned_last_name']); ?></td>
                <td class="action-btns">
                    <a href="<?php echo BASE_URL; ?>/views/tasks/view.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">View</a>
                    <?php if(hasPermission('edit_tasks')): ?><a href="<?php echo BASE_URL; ?>/views/tasks/edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">Edit</a><?php endif; ?>
                    <?php if(hasPermission('delete_tasks')): ?><button onclick="CRM.deleteRecord('task',<?php echo $r['id']; ?>,'<?php echo htmlspecialchars($r['title']); ?>')" class="btn btn-sm btn-danger">Delete</button><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table></div>
</div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
