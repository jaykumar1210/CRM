<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Company.php';
require_once __DIR__ . '/../../models/AuditLog.php';
requireLogin();
$id=(int)($_GET['id']??0); if(!$id) redirect(BASE_URL.'/views/companies/list.php','Invalid ID','error');
$model=new Company(); $record=$model->getById($id);
if(!$record||!canViewRecord($record['owner_id'],'companies')) redirect(BASE_URL.'/views/companies/list.php','Not found or permission denied','error');
$auditModel=new AuditLog();
$timeline=$auditModel->getTimeline('company',$id);
$notes=$auditModel->getNotes('company',$id);
$pageTitle=$record['name']; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header flex-between">
    <div><h2><?php echo htmlspecialchars($record['name']); ?></h2><p><?php echo htmlspecialchars($record['industry']??'Company'); ?></p></div>
    <div class="flex gap-2">
        <?php if(canEditRecord($record['owner_id'],'companies')): ?><a href="<?php echo BASE_URL; ?>/views/companies/edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit</a><?php endif; ?>
        <a href="<?php echo BASE_URL; ?>/views/companies/list.php" class="btn btn-outline">← Back</a>
    </div>
</div>
<div class="detail-grid">
    <div class="detail-main">
        <div class="card mb-3"><div class="card-header"><h3>Company Information</h3></div><div class="card-body">
            <div class="info-grid">
                <div class="info-item"><label>Email</label><p><?php echo htmlspecialchars($record['email']??'-'); ?></p></div>
                <div class="info-item"><label>Phone</label><p><?php echo htmlspecialchars($record['phone']??'-'); ?></p></div>
                <div class="info-item"><label>Website</label><p><?php echo htmlspecialchars($record['website']??'-'); ?></p></div>
                <div class="info-item"><label>Industry</label><p><?php echo htmlspecialchars($record['industry']??'-'); ?></p></div>
                <div class="info-item"><label>City</label><p><?php echo htmlspecialchars($record['city']??'-'); ?></p></div>
                <div class="info-item"><label>Owner</label><p><?php echo htmlspecialchars($record['owner_first_name'].' '.$record['owner_last_name']); ?></p></div>
            </div>
            <?php if($record['notes']): ?><hr class="divider"><label class="info-label">Notes</label><p><?php echo nl2br(htmlspecialchars($record['notes'])); ?></p><?php endif; ?>
        </div></div>
        <div class="card mb-3"><div class="card-header"><h3>Notes</h3></div><div class="card-body">
            <div class="add-note-form">
                <textarea id="note-content" class="form-control" rows="3" placeholder="Add a note..."></textarea>
                <button onclick="CRM.addNote('company',<?php echo $id; ?>,document.getElementById('note-content').value)" class="btn btn-primary mt-1">Add Note</button>
            </div>
            <div id="notes-list" style="margin-top:20px;">
                <?php if(empty($notes)): ?><p class="empty-state">No notes yet</p><?php else: ?>
                <?php foreach($notes as $n): ?><div class="note-item"><div class="note-header"><strong><?php echo htmlspecialchars($n['created_by_name']); ?></strong><span><?php echo timeAgo($n['created_at']); ?></span></div><div class="note-content"><?php echo nl2br(htmlspecialchars($n['content'])); ?></div></div><?php endforeach; endif; ?>
            </div>
        </div></div>
        <div class="card"><div class="card-header"><h3>Activity Timeline</h3></div><div class="card-body">
            <?php if(empty($timeline)): ?><p class="empty-state">No activity recorded</p><?php else: ?>
            <div class="timeline"><?php foreach($timeline as $a): ?>
                <div class="timeline-item"><div class="timeline-dot"></div><div class="timeline-content"><div class="timeline-meta"><strong><?php echo htmlspecialchars($a['first_name'].' '.$a['last_name']); ?></strong> · <?php echo timeAgo($a['created_at']); ?></div><div><?php echo htmlspecialchars($a['description']); ?></div></div></div>
            <?php endforeach; ?></div>
            <?php endif; ?>
        </div></div>
    </div>
    <div class="detail-sidebar"><div class="card"><div class="card-header"><h3>Record Info</h3></div><div class="card-body">
        <div class="info-item"><label>Created</label><p><?php echo formatDateTime($record['created_at']); ?></p></div>
        <div class="info-item"><label>Updated</label><p><?php echo formatDateTime($record['updated_at']); ?></p></div>
    </div></div></div>
</div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
