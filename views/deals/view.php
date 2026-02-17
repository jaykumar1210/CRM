<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Deal.php';
require_once __DIR__ . '/../../models/AuditLog.php';
requireLogin();
$id=(int)($_GET['id']??0); if(!$id) redirect(BASE_URL.'/views/deals/list.php','Invalid ID','error');
$model=new Deal(); $record=$model->getById($id);
if(!$record||!canViewRecord($record['owner_id'],'deals')) redirect(BASE_URL.'/views/deals/list.php','Not found','error');
$auditModel=new AuditLog(); $timeline=$auditModel->getTimeline('deal',$id); $notes=$auditModel->getNotes('deal',$id);
$pageTitle=$record['title']; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header flex-between">
    <div><h2><?php echo htmlspecialchars($record['title']); ?></h2><p><?php echo getStatusBadge($record['stage']); ?> · <?php echo formatCurrency($record['amount']); ?></p></div>
    <div class="flex gap-2">
        <?php if(canEditRecord($record['owner_id'],'deals')): ?><a href="<?php echo BASE_URL; ?>/views/deals/edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit</a><?php endif; ?>
        <a href="<?php echo BASE_URL; ?>/views/deals/list.php" class="btn btn-outline">← Back</a>
    </div>
</div>
<div class="detail-grid">
    <div class="detail-main">
        <div class="card mb-3"><div class="card-header"><h3>Deal Information</h3></div><div class="card-body">
            <div class="info-grid">
                <div class="info-item"><label>Amount</label><p><?php echo formatCurrency($record['amount']); ?></p></div>
                <div class="info-item"><label>Stage</label><p><?php echo getStatusBadge($record['stage']); ?></p></div>
                <div class="info-item"><label>Probability</label><p><?php echo $record['probability']; ?>%</p></div>
                <div class="info-item"><label>Close Date</label><p><?php echo formatDate($record['expected_close_date']); ?></p></div>
                <div class="info-item"><label>Contact</label><p><?php echo $record['contact_first_name'] ? htmlspecialchars($record['contact_first_name'].' '.$record['contact_last_name']) : '-'; ?></p></div>
                <div class="info-item"><label>Company</label><p><?php echo htmlspecialchars($record['company_name']??'-'); ?></p></div>
                <div class="info-item"><label>Owner</label><p><?php echo htmlspecialchars($record['owner_first_name'].' '.$record['owner_last_name']); ?></p></div>
            </div>
            <?php if($record['description']): ?><hr class="divider"><label class="info-label">Description</label><p><?php echo nl2br(htmlspecialchars($record['description'])); ?></p><?php endif; ?>
        </div></div>
        <div class="card mb-3"><div class="card-header"><h3>Notes</h3></div><div class="card-body">
            <textarea id="note-content" class="form-control" rows="3" placeholder="Add a note..."></textarea>
            <button onclick="CRM.addNote('deal',<?php echo $id; ?>,document.getElementById('note-content').value)" class="btn btn-primary mt-1">Add Note</button>
            <div id="notes-list" style="margin-top:20px;">
                <?php if(empty($notes)): ?><p class="empty-state">No notes yet</p><?php else: ?>
                <?php foreach($notes as $n): ?><div class="note-item"><div class="note-header"><strong><?php echo htmlspecialchars($n['created_by_name']); ?></strong><span><?php echo timeAgo($n['created_at']); ?></span></div><div class="note-content"><?php echo nl2br(htmlspecialchars($n['content'])); ?></div></div><?php endforeach; endif; ?>
            </div>
        </div></div>
        <div class="card"><div class="card-header"><h3>Activity Timeline</h3></div><div class="card-body">
            <?php if(empty($timeline)): ?><p class="empty-state">No activity recorded</p><?php else: ?>
            <div class="timeline"><?php foreach($timeline as $a): ?><div class="timeline-item"><div class="timeline-dot"></div><div class="timeline-content"><div class="timeline-meta"><strong><?php echo htmlspecialchars($a['first_name'].' '.$a['last_name']); ?></strong> · <?php echo timeAgo($a['created_at']); ?></div><div><?php echo htmlspecialchars($a['description']); ?></div></div></div><?php endforeach; ?></div>
            <?php endif; ?>
        </div></div>
    </div>
    <div class="detail-sidebar"><div class="card"><div class="card-header"><h3>Record Info</h3></div><div class="card-body">
        <div class="info-item"><label>Created</label><p><?php echo formatDateTime($record['created_at']); ?></p></div>
        <div class="info-item"><label>Updated</label><p><?php echo formatDateTime($record['updated_at']); ?></p></div>
    </div></div></div>
</div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
