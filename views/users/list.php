<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/User.php';
requireLogin(); requirePermission('manage_users');
$model=new User(); $users=$model->getAll();
$pageTitle='User Management'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header flex-between">
    <div><h2>Users</h2><p>Manage system users and roles</p></div>
    <a href="<?php echo BASE_URL; ?>/views/users/create.php" class="btn btn-primary">+ New User</a>
</div>
<div class="card"><div class="card-body">
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach($users as $u): ?>
            <tr>
                <td><?php echo htmlspecialchars($u['first_name'].' '.$u['last_name']); ?></td>
                <td><?php echo htmlspecialchars($u['username']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><span class="badge badge-primary"><?php echo htmlspecialchars($u['role_name']); ?></span></td>
                <td><?php echo $u['is_active']?'<span class="badge badge-success">Active</span>':'<span class="badge badge-secondary">Inactive</span>'; ?></td>
                <td><?php echo formatDate($u['created_at']); ?></td>
                <td class="action-btns">
                    <a href="<?php echo BASE_URL; ?>/views/users/edit.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                    <?php if($u['id']!=getCurrentUserId()): ?><button onclick="CRM.deleteRecord('user',<?php echo $u['id']; ?>,'<?php echo htmlspecialchars($u['username']); ?>')" class="btn btn-sm btn-danger">Delete</button><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
