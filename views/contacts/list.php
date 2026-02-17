<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Contact.php';
requireLogin();
if (!hasPermission('view_own_contacts')&&!hasPermission('view_team_contacts')&&!hasPermission('view_all_contacts'))
    redirect(BASE_URL.'/index.php','Permission denied','error');
$model   = new Contact();
$filters = ['search' => $_GET['search'] ?? ''];
$contacts = $model->getAll($filters);
$pageTitle = 'Contacts';
include __DIR__ . '/../layouts/header.php';
?>
<div class="page-header flex-between">
    <div><h2>Contacts</h2><p><?php echo count($contacts); ?> records found</p></div>
    <?php if (hasPermission('create_contacts')): ?>
        <a href="<?php echo BASE_URL; ?>/views/contacts/create.php" class="btn btn-primary">+ New Contact</a>
    <?php endif; ?>
</div>
<div class="card">
    <div class="card-body">
        <form method="GET" class="filter-bar">
            <input type="text" name="search" class="form-control" placeholder="Search contacts..." value="<?php echo htmlspecialchars($filters['search']); ?>" style="max-width:300px">
            <button type="submit" class="btn btn-outline">Search</button>
            <?php if ($filters['search']): ?><a href="?" class="btn btn-outline">Clear</a><?php endif; ?>
        </form>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th>Position</th><th>Owner</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (empty($contacts)): ?>
                    <tr><td colspan="7" class="text-center"><p class="empty-state">No contacts found</p></td></tr>
                <?php else: foreach ($contacts as $r): ?>
                    <tr>
                        <td><a href="<?php echo BASE_URL; ?>/views/contacts/view.php?id=<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['first_name'].' '.$r['last_name']); ?></a></td>
                        <td><?php echo htmlspecialchars($r['email']??'-'); ?></td>
                        <td><?php echo htmlspecialchars($r['phone']??'-'); ?></td>
                        <td><?php echo htmlspecialchars($r['company_name']??'-'); ?></td>
                        <td><?php echo htmlspecialchars($r['position']??'-'); ?></td>
                        <td><?php echo htmlspecialchars($r['owner_first_name'].' '.$r['owner_last_name']); ?></td>
                        <td class="action-btns">
                            <a href="<?php echo BASE_URL; ?>/views/contacts/view.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">View</a>
                            <?php if (canEditRecord($r['owner_id'],'contacts')): ?>
                                <a href="<?php echo BASE_URL; ?>/views/contacts/edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                            <?php endif; ?>
                            <?php if (canDeleteRecord($r['owner_id'],'contacts')): ?>
                                <button onclick="CRM.deleteRecord('contact',<?php echo $r['id']; ?>,'<?php echo htmlspecialchars($r['first_name'].' '.$r['last_name']); ?>')" class="btn btn-sm btn-danger">Delete</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
