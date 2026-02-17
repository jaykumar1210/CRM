<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/AuditLog.php';
requireLogin(); requirePermission('view_audit_logs');
$model=new AuditLog();
$filters=['user_id'=>$_GET['user_id']??'','table_name'=>$_GET['table_name']??'','action'=>$_GET['action']??''];
$logs=$model->getAll($filters);
$pageTitle='Audit Logs'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header"><h2>Audit Logs</h2><p>Track all system changes</p></div>
<div class="card"><div class="card-body">
    <form method="GET" class="filter-bar">
        <select name="table_name" class="form-control" style="max-width:150px"><option value="">All Tables</option>
            <?php foreach(['users','contacts','companies','deals','tasks'] as $t): ?><option value="<?php echo $t; ?>" <?php echo $filters['table_name']==$t?'selected':''; ?>><?php echo ucfirst($t); ?></option><?php endforeach; ?>
        </select>
        <select name="action" class="form-control" style="max-width:150px"><option value="">All Actions</option>
            <?php foreach(['create','update','delete','login','logout'] as $a): ?><option value="<?php echo $a; ?>" <?php echo $filters['action']==$a?'selected':''; ?>><?php echo ucfirst($a); ?></option><?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        <?php if($filters['table_name']||$filters['action']): ?><a href="?" class="btn btn-outline">Clear</a><?php endif; ?>
    </form>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Table</th><th>Record ID</th><th>IP Address</th></tr></thead>
        <tbody>
        <?php if(empty($logs)): ?><tr><td colspan="6" class="text-center"><p class="empty-state">No logs found</p></td></tr>
        <?php else: foreach($logs as $l): ?>
            <tr>
                <td><?php echo formatDateTime($l['created_at']); ?></td>
                <td><?php echo htmlspecialchars($l['username']??'System'); ?></td>
                <td><span class="badge <?php echo in_array($l['action'],['create'])? 'badge-success':(in_array($l['action'],['delete'])?'badge-danger':'badge-info'); ?>"><?php echo htmlspecialchars($l['action']); ?></span></td>
                <td><?php echo htmlspecialchars($l['table_name']); ?></td>
                <td>#<?php echo $l['record_id']; ?></td>
                <td><?php echo htmlspecialchars($l['ip_address']??'-'); ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table></div>
</div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
