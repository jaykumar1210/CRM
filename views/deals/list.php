<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Deal.php';
requireLogin();
if(!hasPermission('view_own_deals')&&!hasPermission('view_team_deals')&&!hasPermission('view_all_deals')) redirect(BASE_URL.'/index.php','Permission denied','error');
$model=new Deal(); $filters=['search'=>$_GET['search']??'','stage'=>$_GET['stage']??''];
$records=$model->getAll($filters); $stats=$model->getStats();
$pageTitle='Deals'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header flex-between">
    <div><h2>Deals</h2><p><?php echo count($records); ?> deals · Pipeline: <?php echo formatCurrency($stats['pipeline_amount']??0); ?></p></div>
    <?php if(hasPermission('create_deals')): ?><a href="<?php echo BASE_URL; ?>/views/deals/create.php" class="btn btn-primary">+ New Deal</a><?php endif; ?>
</div>
<div class="card"><div class="card-body">
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="form-control" placeholder="Search deals..." value="<?php echo htmlspecialchars($filters['search']); ?>" style="max-width:250px">
        <select name="stage" class="form-control" style="max-width:160px">
            <option value="">All Stages</option>
            <?php foreach(['lead','qualified','proposal','negotiation','won','lost'] as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $filters['stage']==$s?'selected':''; ?>><?php echo ucfirst($s); ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        <?php if($filters['search']||$filters['stage']): ?><a href="?" class="btn btn-outline">Clear</a><?php endif; ?>
    </form>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Title</th><th>Company</th><th>Contact</th><th>Amount</th><th>Stage</th><th>Probability</th><th>Close Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($records)): ?><tr><td colspan="8" class="text-center"><p class="empty-state">No deals found</p></td></tr>
        <?php else: foreach($records as $r): ?>
            <tr>
                <td><a href="<?php echo BASE_URL; ?>/views/deals/view.php?id=<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['title']); ?></a></td>
                <td><?php echo htmlspecialchars($r['company_name']??'-'); ?></td>
                <td><?php echo $r['contact_first_name'] ? htmlspecialchars($r['contact_first_name'].' '.$r['contact_last_name']) : '-'; ?></td>
                <td><?php echo formatCurrency($r['amount']); ?></td>
                <td><?php echo getStatusBadge($r['stage']); ?></td>
                <td><?php echo $r['probability']; ?>%</td>
                <td><?php echo formatDate($r['expected_close_date']); ?></td>
                <td class="action-btns">
                    <a href="<?php echo BASE_URL; ?>/views/deals/view.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">View</a>
                    <?php if(canEditRecord($r['owner_id'],'deals')): ?><a href="<?php echo BASE_URL; ?>/views/deals/edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">Edit</a><?php endif; ?>
                    <?php if(canDeleteRecord($r['owner_id'],'deals')): ?><button onclick="CRM.deleteRecord('deal',<?php echo $r['id']; ?>,'<?php echo htmlspecialchars($r['title']); ?>')" class="btn btn-sm btn-danger">Delete</button><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table></div>
</div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
