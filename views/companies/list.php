<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Company.php';
requireLogin();
if (!hasPermission('view_own_companies')&&!hasPermission('view_team_companies')&&!hasPermission('view_all_companies'))
    redirect(BASE_URL.'/index.php','Permission denied','error');
$model = new Company();
$filters = ['search'=>$_GET['search']??''];
$records = $model->getAll($filters);
$pageTitle = 'Companies';
include __DIR__.'/../layouts/header.php';
?>
<div class="page-header flex-between">
    <div><h2>Companies</h2><p><?php echo count($records); ?> records found</p></div>
    <?php if (hasPermission('create_companies')): ?><a href="<?php echo BASE_URL; ?>/views/companies/create.php" class="btn btn-primary">+ New Company</a><?php endif; ?>
</div>
<div class="card"><div class="card-body">
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="form-control" placeholder="Search companies..." value="<?php echo htmlspecialchars($filters['search']); ?>" style="max-width:300px">
        <button type="submit" class="btn btn-outline">Search</button>
        <?php if ($filters['search']): ?><a href="?" class="btn btn-outline">Clear</a><?php endif; ?>
    </form>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Name</th><th>Industry</th><th>Email</th><th>Phone</th><th>City</th><th>Contacts</th><th>Owner</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (empty($records)): ?><tr><td colspan="8" class="text-center"><p class="empty-state">No companies found</p></td></tr>
        <?php else: foreach($records as $r): ?>
            <tr>
                <td><a href="<?php echo BASE_URL; ?>/views/companies/view.php?id=<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['name']); ?></a></td>
                <td><?php echo htmlspecialchars($r['industry']??'-'); ?></td>
                <td><?php echo htmlspecialchars($r['email']??'-'); ?></td>
                <td><?php echo htmlspecialchars($r['phone']??'-'); ?></td>
                <td><?php echo htmlspecialchars($r['city']??'-'); ?></td>
                <td><?php echo $r['contact_count']; ?></td>
                <td><?php echo htmlspecialchars($r['owner_first_name'].' '.$r['owner_last_name']); ?></td>
                <td class="action-btns">
                    <a href="<?php echo BASE_URL; ?>/views/companies/view.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">View</a>
                    <?php if (canEditRecord($r['owner_id'],'companies')): ?><a href="<?php echo BASE_URL; ?>/views/companies/edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">Edit</a><?php endif; ?>
                    <?php if (canDeleteRecord($r['owner_id'],'companies')): ?><button onclick="CRM.deleteRecord('company',<?php echo $r['id']; ?>,'<?php echo htmlspecialchars($r['name']); ?>')" class="btn btn-sm btn-danger">Delete</button><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table></div>
</div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
