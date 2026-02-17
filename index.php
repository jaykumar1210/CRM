<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/permissions.php';
require_once __DIR__ . '/models/Contact.php';
require_once __DIR__ . '/models/Company.php';
require_once __DIR__ . '/models/Deal.php';
require_once __DIR__ . '/models/Task.php';

requireLogin();

$contactModel = new Contact();
$companyModel = new Company();
$dealModel    = new Deal();
$taskModel    = new Task();

$stats = [
    'contacts'       => $contactModel->getCount(),
    'companies'      => $companyModel->getCount(),
    'tasks'          => $taskModel->getCount(),
    'deals'          => $dealModel->getStats(),
    'upcoming_tasks' => $taskModel->getUpcoming(5),
];

$recentContacts = array_slice($contactModel->getAll(), 0, 5);
$recentDeals    = array_slice($dealModel->getAll(), 0, 5);

$pageTitle = 'Dashboard';
include __DIR__ . '/views/layouts/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">👤</div>
        <div class="stat-details">
            <h3><?php echo number_format($stats['contacts']); ?></h3>
            <p>Total Contacts</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏢</div>
        <div class="stat-details">
            <h3><?php echo number_format($stats['companies']); ?></h3>
            <p>Companies</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-details">
            <h3><?php echo formatCurrency($stats['deals']['pipeline_amount'] ?? 0); ?></h3>
            <p>Pipeline Value</p>
            <small><?php echo $stats['deals']['pipeline_count'] ?? 0; ?> active deals</small>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-details">
            <h3><?php echo formatCurrency($stats['deals']['won_amount'] ?? 0); ?></h3>
            <p>Won Revenue</p>
            <small><?php echo $stats['deals']['won_count'] ?? 0; ?> deals closed</small>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Upcoming Tasks -->
    <div class="dashboard-widget">
        <div class="widget-header">
            <h3>⏰ Upcoming Tasks</h3>
            <a href="<?php echo BASE_URL; ?>/views/tasks/list.php" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="widget-content">
            <?php if (!empty($stats['upcoming_tasks'])): ?>
                <div class="task-list">
                    <?php foreach ($stats['upcoming_tasks'] as $task): ?>
                        <div class="task-item">
                            <div><?php echo getPriorityBadge($task['priority']); ?></div>
                            <div class="task-info">
                                <h4><a href="<?php echo BASE_URL; ?>/views/tasks/view.php?id=<?php echo $task['id']; ?>"><?php echo htmlspecialchars($task['title']); ?></a></h4>
                                <p class="task-meta">Due: <?php echo formatDateTime($task['due_date']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-state">🎉 No upcoming tasks</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Contacts -->
    <div class="dashboard-widget">
        <div class="widget-header">
            <h3>👤 Recent Contacts</h3>
            <a href="<?php echo BASE_URL; ?>/views/contacts/list.php" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="widget-content">
            <?php if (!empty($recentContacts)): ?>
                <div class="contact-list">
                    <?php foreach ($recentContacts as $c): ?>
                        <div class="contact-item">
                            <div class="contact-avatar"><?php echo strtoupper(substr($c['first_name'],0,1).substr($c['last_name'],0,1)); ?></div>
                            <div class="contact-info">
                                <h4><a href="<?php echo BASE_URL; ?>/views/contacts/view.php?id=<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['first_name'].' '.$c['last_name']); ?></a></h4>
                                <p><?php echo htmlspecialchars($c['email'] ?? '-'); ?></p>
                                <?php if ($c['company_name']): ?><small><?php echo htmlspecialchars($c['company_name']); ?></small><?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-state">No contacts yet</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Deals -->
    <div class="dashboard-widget dashboard-widget-wide">
        <div class="widget-header">
            <h3>💼 Recent Deals</h3>
            <a href="<?php echo BASE_URL; ?>/views/deals/list.php" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="widget-content">
            <?php if (!empty($recentDeals)): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Deal</th><th>Company</th><th>Amount</th><th>Stage</th><th>Close Date</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentDeals as $d): ?>
                                <tr>
                                    <td><a href="<?php echo BASE_URL; ?>/views/deals/view.php?id=<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['title']); ?></a></td>
                                    <td><?php echo htmlspecialchars($d['company_name'] ?? '-'); ?></td>
                                    <td><?php echo formatCurrency($d['amount']); ?></td>
                                    <td><?php echo getStatusBadge($d['stage']); ?></td>
                                    <td><?php echo formatDate($d['expected_close_date']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty-state">No deals yet</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>
