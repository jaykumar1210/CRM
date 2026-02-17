<?php
$cur = basename($_SERVER['PHP_SELF'], '.php');
$dir = basename(dirname($_SERVER['PHP_SELF']));
function navActive($pages, $cur, $dir='') {
    if (is_array($pages)) return (in_array($cur,$pages)||in_array($dir,$pages)) ? 'active' : '';
    return ($cur===$pages||$dir===$pages) ? 'active' : '';
}
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div style="font-size:24px;">🚀</div>
        <h2><?php echo APP_NAME; ?></h2>
    </div>
    <nav class="sidebar-nav">
        <a href="<?php echo BASE_URL; ?>/index.php" class="nav-item <?php echo navActive('index',$cur,$dir); ?>">
            <span class="nav-icon">📊</span><span class="nav-text">Dashboard</span>
        </a>
        <?php if (hasPermission('view_own_contacts')||hasPermission('view_team_contacts')||hasPermission('view_all_contacts')): ?>
        <a href="<?php echo BASE_URL; ?>/views/contacts/list.php" class="nav-item <?php echo navActive('contacts',$cur,$dir); ?>">
            <span class="nav-icon">👤</span><span class="nav-text">Contacts</span>
        </a>
        <?php endif; ?>
        <?php if (hasPermission('view_own_companies')||hasPermission('view_team_companies')||hasPermission('view_all_companies')): ?>
        <a href="<?php echo BASE_URL; ?>/views/companies/list.php" class="nav-item <?php echo navActive('companies',$cur,$dir); ?>">
            <span class="nav-icon">🏢</span><span class="nav-text">Companies</span>
        </a>
        <?php endif; ?>
        <?php if (hasPermission('view_own_deals')||hasPermission('view_team_deals')||hasPermission('view_all_deals')): ?>
        <a href="<?php echo BASE_URL; ?>/views/deals/list.php" class="nav-item <?php echo navActive('deals',$cur,$dir); ?>">
            <span class="nav-icon">💼</span><span class="nav-text">Deals</span>
        </a>
        <?php endif; ?>
        <?php if (hasPermission('view_own_tasks')||hasPermission('view_all_tasks')): ?>
        <a href="<?php echo BASE_URL; ?>/views/tasks/list.php" class="nav-item <?php echo navActive('tasks',$cur,$dir); ?>">
            <span class="nav-icon">✅</span><span class="nav-text">Tasks</span>
        </a>
        <?php endif; ?>
        <?php if (hasPermission('manage_users')): ?>
        <div class="nav-divider"></div>
        <a href="<?php echo BASE_URL; ?>/views/users/list.php" class="nav-item <?php echo navActive('users',$cur,$dir); ?>">
            <span class="nav-icon">👥</span><span class="nav-text">Users</span>
        </a>
        <?php endif; ?>
        <?php if (hasPermission('view_audit_logs')): ?>
        <a href="<?php echo BASE_URL; ?>/views/audit/logs.php" class="nav-item <?php echo navActive('audit',$cur,$dir); ?>">
            <span class="nav-icon">📋</span><span class="nav-text">Audit Logs</span>
        </a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?php echo strtoupper(substr(getCurrentUserName(),0,2)); ?></div>
            <div class="user-details">
                <div class="user-name"><?php echo htmlspecialchars(getCurrentUserName()); ?></div>
                <div class="user-role-badge"><?php echo htmlspecialchars(getCurrentUserRole()); ?></div>
            </div>
        </div>
    </div>
</aside>
