<?php if (!defined('APP_NAME')) die('Direct access not permitted'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo htmlspecialchars(generateCSRFToken(), ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="crm-base-url" content="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle).' – ' : ''; ?><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
<div class="app-container">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <header class="top-header">
            <div class="header-left">
                <button class="menu-toggle" onclick="CRM.toggleSidebar()" aria-label="Toggle menu">
                    <span></span><span></span><span></span>
                </button>
                <h1 class="page-title"><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard'; ?></h1>
            </div>
            <div class="header-right">
                <div class="user-menu">
                    <div class="user-avatar-sm"><?php echo strtoupper(substr(getCurrentUserName(),0,2)); ?></div>
                    <span class="user-name"><?php echo htmlspecialchars(getCurrentUserName()); ?></span>
                    <span class="role-tag"><?php echo htmlspecialchars(getCurrentUserRole()); ?></span>
                    <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-sm btn-outline">Logout</a>
                </div>
            </div>
        </header>
        <div class="content-wrapper">
            <?php if ($m = getFlashMessage('success')): ?><div class="alert alert-success"><?php echo htmlspecialchars($m); ?></div><?php endif; ?>
            <?php if ($m = getFlashMessage('error')):   ?><div class="alert alert-error"><?php echo htmlspecialchars($m); ?></div><?php endif; ?>
            <?php if ($m = getFlashMessage('warning')): ?><div class="alert alert-warning"><?php echo htmlspecialchars($m); ?></div><?php endif; ?>
